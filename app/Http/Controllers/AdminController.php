<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\ActivitySession;
use App\Models\AdminAuditLog;
use App\Models\AdminNotificationHistory;
use App\Models\AiRecommendation;
use App\Models\DailyMetric;
use App\Models\DigitalUsageLog;
use App\Models\Notification;
use App\Models\OccupationOption;
use App\Models\RecommendationFeedback;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function admin(): void { abort_unless(Auth::user()?->role === 'admin', 403); }

    public function index()
    {
        $this->admin();
        $categoryLabels = ActivityCategory::query()->withCount('activities')->orderBy('category_name')->get();
        $days = collect(range(6, 0))->map(fn ($offset) => now()->subDays($offset)->toDateString());
        $metrics = DailyMetric::query()->whereBetween('metric_date', [$days->first(), $days->last()])->get();
        $daily = $days->map(fn ($date) => [
            'date' => $date,
            'focus' => (int) $metrics->filter(fn ($metric) => $metric->metric_date?->toDateString() === $date)->sum('total_focus_minutes'),
            'break' => (int) $metrics->filter(fn ($metric) => $metric->metric_date?->toDateString() === $date)->sum('total_break_minutes'),
        ]);
        return view('admin.dashboard', [
            'usersTotal' => User::where('role', 'user')->count(),
            'userStatuses' => User::where('role', 'user')->selectRaw('account_status, COUNT(*) as total')->groupBy('account_status')->pluck('total', 'account_status'),
            'totalActivities' => Activity::count(), 'completedActivities' => Activity::where('status', 'completed')->count(),
            'focusMinutes' => ActivitySession::where('session_type', 'focus')->sum('duration_minutes'),
            'digitalMinutes' => DigitalUsageLog::sum('duration_minutes'),
            'recommendationTotal' => AiRecommendation::count(),
            'averageRating' => RecommendationFeedback::whereNotNull('usefulness_rating')->avg('usefulness_rating'),
            'categoryLabels' => $categoryLabels, 'daily' => $daily,
            'activeCategories' => ActivityCategory::where('is_active', true)->count(),
            'sentNotifications' => Notification::whereNotNull('sent_at')->count(),
            'logs' => AdminAuditLog::with('actor')->latest('created_at')->take(5)->get(),
        ]);
    }

    public function users(Request $request)
    {
        $this->admin();
        $users = User::query()->with(['profile.occupationOption', 'preference'])->withCount(['activities', 'activitySessions'])
            ->when($request->filled('q'), fn (Builder $q) => $q->where(fn (Builder $q) => $q->where('full_name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')))
            ->when($request->filled('status'), fn (Builder $q) => $q->where('account_status', $request->status))
            ->orderBy('full_name')->paginate(20)->withQueryString();
        $occupations = OccupationOption::query()->orderBy('label')->get();
        return view('admin.users', compact('users', 'occupations'));
    }

    public function updateUserStatus(Request $request, int $user_id)
    {
        $this->admin(); $data = $request->validate(['account_status' => ['required', Rule::in(['active','inactive','suspended'])]]);
        $user = User::findOrFail($user_id); abort_if($user->user_id === Auth::id() && $data['account_status'] !== 'active', 422, 'Anda tidak dapat menonaktifkan akun sendiri.'); $user->update($data); $this->audit('user.status_updated','users',$user->user_id,$data);
        return back()->with('status','Status akun diperbarui.');
    }

    public function updateUserOccupation(Request $request, int $user_id)
    {
        $this->admin();
        $data = $request->validate([
            'occupation' => ['required', Rule::exists('occupation_options', 'slug')],
        ]);

        $user = User::findOrFail($user_id);
        $previousOccupation = $user->profile?->occupation;

        DB::transaction(function () use ($user, $data): void {
            $profile = UserProfile::firstOrNew(['user_id' => $user->user_id]);
            if (! $profile->exists) {
                $profile->fill([
                    'primary_goal' => null,
                    'productive_start' => '09:00:00',
                    'productive_end' => '17:00:00',
                    'timezone' => 'Asia/Jakarta',
                ]);
            }
            $profile->occupation = $data['occupation'];
            $profile->save();
        });

        $this->audit('user.occupation_updated', 'user_profiles', $user->user_id, [
            'before' => ['occupation' => $previousOccupation],
            'after' => $data,
        ]);

        return back()->with('status', 'Pekerjaan pengguna berhasil diperbarui. Peran akun dikelola oleh sistem.');
    }

    public function categories()
    {
        $this->admin(); return view('admin.categories', ['categories' => ActivityCategory::withCount('activities')->orderBy('category_name')->get()]);
    }

    public function occupations()
    {
        $this->admin();

        return view('admin.occupations', [
            'occupations' => OccupationOption::query()->withCount('profiles')->orderBy('label')->get(),
        ]);
    }

    public function storeOccupation(Request $request)
    {
        $this->admin();
        $data = $request->validate(['label' => ['required', 'string', 'max:100', 'unique:occupation_options,label']]);
        $slug = Str::slug($data['label']);
        abort_if($slug === '', 422, 'Nama pekerjaan harus berisi huruf atau angka.');
        Validator::make(['slug' => $slug], ['slug' => ['required', 'unique:occupation_options,slug']])->validate();

        $occupation = OccupationOption::create(['slug' => $slug, 'label' => $data['label'], 'is_active' => true]);
        $this->audit('occupation.created', 'occupation_options', $occupation->occupation_option_id, $occupation->only(['slug', 'label', 'is_active']));

        return back()->with('status', 'Pilihan pekerjaan berhasil ditambahkan dan tersedia pada formulir pendaftaran.');
    }

    public function updateOccupation(Request $request, int $occupation_option_id)
    {
        $this->admin();
        $occupation = OccupationOption::findOrFail($occupation_option_id);
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100', Rule::unique('occupation_options', 'label')->ignore($occupation_option_id, 'occupation_option_id')],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if (! $data['is_active'] && $occupation->is_active) {
            $hasOtherActiveOption = OccupationOption::query()
                ->where('is_active', true)
                ->where('occupation_option_id', '!=', $occupation_option_id)
                ->exists();
            abort_if(! $hasOtherActiveOption, 422, 'Minimal satu pilihan pekerjaan harus tetap aktif.');
        }

        $before = $occupation->only(['slug', 'label', 'is_active']);
        $occupation->update($data);
        $this->audit('occupation.updated', 'occupation_options', $occupation->occupation_option_id, [
            'before' => $before,
            'after' => $occupation->only(['slug', 'label', 'is_active']),
        ]);

        return back()->with('status', 'Pilihan pekerjaan berhasil diperbarui.');
    }

    public function initializeCategories()
    {
        $this->admin();
        abort_unless(ActivityCategory::count() === 0, 409, 'Inisialisasi hanya tersedia saat kategori kosong.');
        $defaults = [
            ['category_name'=>'Work','description'=>'Pekerjaan dan tugas profesional','color_code'=>'#8B5CF6','is_active'=>true],
            ['category_name'=>'Study','description'=>'Belajar dan pengembangan diri','color_code'=>'#06B6D4','is_active'=>true],
            ['category_name'=>'Personal','description'=>'Urusan pribadi','color_code'=>'#F59E0B','is_active'=>true],
            ['category_name'=>'Exercise','description'=>'Olahraga dan aktivitas fisik','color_code'=>'#10B981','is_active'=>true],
            ['category_name'=>'Rest','description'=>'Istirahat dan pemulihan','color_code'=>'#64748B','is_active'=>true],
            ['category_name'=>'Social','description'=>'Aktivitas sosial','color_code'=>'#EC4899','is_active'=>true],
            ['category_name'=>'Other','description'=>'Aktivitas lainnya','color_code'=>'#F97316','is_active'=>true],
        ];
        foreach ($defaults as $category) ActivityCategory::create($category);
        $this->audit('categories.initialized','activity_categories',null,['category_names'=>array_column($defaults,'category_name')]);
        return back()->with('status','7 kategori default berhasil diinisialisasi.');
    }
    public function storeCategory(Request $request)
    {
        $this->admin(); $data=$request->validate(['category_name'=>'required|string|max:50|unique:activity_categories,category_name','description'=>'nullable|string','color_code'=>'required|string|regex:/^#[0-9A-Fa-f]{6}$/','is_active'=>'nullable|boolean']);
        $data['is_active']=$request->boolean('is_active'); $category=ActivityCategory::create($data); $this->audit('category.created','activity_categories',$category->category_id,$data);
        return back()->with('status','Kategori ditambahkan.');
    }
    public function updateCategory(Request $request, int $category_id)
    {
        $this->admin(); $category=ActivityCategory::findOrFail($category_id); $data=$request->validate(['category_name'=>['required','string','max:50',Rule::unique('activity_categories','category_name')->ignore($category_id,'category_id')],'description'=>'nullable|string','color_code'=>'required|string|regex:/^#[0-9A-Fa-f]{6}$/','is_active'=>'nullable|boolean']);
        $data['is_active']=$request->boolean('is_active'); $category->update($data); $this->audit('category.updated','activity_categories',$category->category_id,$data);
        return back()->with('status','Kategori diperbarui.');
    }

    public function deleteCategory(int $category_id)
    {
        $this->admin();
        $category = ActivityCategory::withCount('activities')->findOrFail($category_id);
        abort_if($category->activities_count > 0, 422, 'Kategori yang sudah digunakan tugas tidak dapat dihapus. Nonaktifkan kategori tersebut.');

        $this->audit('category.deleted', 'activity_categories', $category->category_id, [
            'category_name' => $category->category_name,
        ]);
        $category->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }

    public function notifications()
    {
        $this->admin(); return view('admin.notifications', ['users'=>User::where('role','user')->where('account_status','active')->orderBy('full_name')->get(['user_id','full_name','email']), 'notifications'=>AdminNotificationHistory::latest('sent_at')->paginate(20)]);
    }
    public function sendNotification(Request $request)
    {
        $this->admin(); $data=$request->validate(['target'=>['required',Rule::in(['all','user'])],'user_id'=>'required_if:target,user|nullable|exists:users,user_id','notification_type'=>['required',Rule::in(['system','reminder'])],'title'=>'required|string|max:150','message'=>'required|string|max:2000']);
        $recipients=$data['target']==='all'
            ? User::where('role','user')->where('account_status','active')->pluck('user_id')
            : User::where('user_id',$data['user_id'])->where('role','user')->where('account_status','active')->pluck('user_id');
        abort_if($recipients->isEmpty(),422,'Penerima harus akun User yang aktif; akun Admin tidak dapat menerima notifikasi sistem.');
        foreach ($recipients as $recipient) Notification::create(['user_id'=>$recipient,'notification_type'=>$data['notification_type'],'title'=>$data['title'],'message'=>$data['message'],'sent_at'=>now(),'is_read'=>false]);
        AdminNotificationHistory::create(['admin_user_id'=>Auth::id(),'target'=>$data['target'],'recipient_count'=>$recipients->count(),'notification_type'=>$data['notification_type'],'title'=>$data['title'],'message'=>$data['message'],'sent_at'=>now()]);
        $this->audit('notification.sent','notifications',null,['target'=>$data['target'],'recipient_count'=>$recipients->count(),'notification_type'=>$data['notification_type'],'title'=>$data['title']]);
        return back()->with('status','Notifikasi dikirim ke '.$recipients->count().' pengguna.');
    }

    public function deleteNotificationHistory(int $historyId)
    {
        $this->admin();
        $history = AdminNotificationHistory::findOrFail($historyId);
        $history->delete();
        $this->audit('notification.history_deleted', 'admin_notification_histories', $historyId, ['title' => $history->title]);

        return back()->with('status', 'Riwayat kiriman dihapus. Notifikasi di kotak masuk pengguna tetap tersimpan.');
    }

    public function aiMonitor()
    {
        $this->admin(); $recommendations=AiRecommendation::query()->with(['user:user_id,full_name','feedbacks'])
            ->select(['recommendation_id','user_id','recommendation_type','recommendation_title','priority','model_name','status','generated_at'])->latest('generated_at')->paginate(20);
        return view('admin.ai-monitor',['total'=>AiRecommendation::count(),'adopted'=>AiRecommendation::whereIn('status',['accepted','completed'])->count(),'rating'=>round((float)RecommendationFeedback::whereNotNull('usefulness_rating')->avg('usefulness_rating'),1),'recommendations'=>$recommendations]);
    }

    public function deleteAiRecommendation(int $recommendationId)
    {
        $this->admin();
        $recommendation = AiRecommendation::query()->findOrFail($recommendationId);

        if (! in_array($recommendation->status, ['accepted', 'completed', 'rejected'], true)) {
            return back()->with('error', 'Rekomendasi berstatus pending tidak dapat dihapus dari riwayat.');
        }

        DB::transaction(function () use ($recommendation) {
            $recommendationId = (int) $recommendation->recommendation_id;
            $feedbackCount = $recommendation->feedbacks()->count();
            $recommendation->feedbacks()->delete();
            $recommendation->delete();
            $this->audit('ai_recommendation.deleted', 'ai_recommendations', $recommendationId, [
                'title' => $recommendation->recommendation_title,
                'status' => $recommendation->status,
                'feedback_deleted' => $feedbackCount,
            ]);
        });

        return back()->with('status', 'Rekomendasi dan umpan baliknya dihapus dari riwayat.');
    }

    public function auditLogs(Request $request)
    {
        $this->admin(); $logs=AdminAuditLog::with('actor')->when($request->filled('action'),fn(Builder $q)=>$q->where('action',$request->action))->when($request->filled('entity_name'),fn(Builder $q)=>$q->where('entity_name',$request->entity_name))->latest('created_at')->paginate(30)->withQueryString();
        return view('admin.audit-logs',['logs'=>$logs,'actions'=>AdminAuditLog::distinct()->orderBy('action')->pluck('action'),'entities'=>AdminAuditLog::distinct()->orderBy('entity_name')->pluck('entity_name')]);
    }

    private function audit(string $action,string $entity,?int $id,array $details): void
    {
        AdminAuditLog::create(['actor_user_id'=>Auth::id(),'action'=>$action,'entity_name'=>$entity,'entity_id'=>$id,'details'=>$details,'ip_address'=>request()->ip()]);
    }
}
