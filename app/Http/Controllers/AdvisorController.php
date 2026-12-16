<?php
namespace App\Http\Controllers;
use App\Models\AiRecommendation;use App\Models\RecommendationFeedback;use App\Services\AiAdvisorService;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;use Carbon\Carbon;
class AdvisorController extends Controller{
 public function index(Request $r){$date=Carbon::parse($r->query('date',today()->toDateString()))->toDateString();return view('modules.advisor',['date'=>$date,'rows'=>AiRecommendation::where('user_id',Auth::id())->with('feedbacks')->orderByDesc('generated_at')->get()]);}
 public function generate(Request $r,AiAdvisorService $s){$d=$r->validate(['source_date'=>'required|date']);$x=$s->generate(Auth::id(),$d['source_date']);return redirect()->route('advisor.index',['date'=>$d['source_date']])->with($x?'status':'warning',$x?'Rekomendasi dibuat dari data yang tersedia.':'Data belum lengkap. Isi check-in atau catat aktivitas pada tanggal tersebut terlebih dahulu.');}
 private function owned(int $id){return AiRecommendation::where('user_id',Auth::id())->where('recommendation_id',$id)->firstOrFail();}
 public function status(Request $r,int $recommendation_id){$d=$r->validate(['status'=>'required|in:accepted,completed,rejected,dismissed']);$this->owned($recommendation_id)->update(['status'=>$d['status']]);return back()->with('status','Status rekomendasi diperbarui.');}
 public function feedback(Request $r,int $recommendation_id){$x=$this->owned($recommendation_id);$d=$r->validate(['usefulness_rating'=>'nullable|integer|min:1|max:5','implementation_status'=>'required|in:not_started,in_progress,completed,skipped','feedback_notes'=>'nullable|string|max:5000']);$d['user_id']=Auth::id();$d['recommendation_id']=$x->recommendation_id;RecommendationFeedback::create($d);return back()->with('status','Umpan balik tersimpan.');}
}
