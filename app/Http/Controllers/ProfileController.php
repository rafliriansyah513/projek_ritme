<?php
namespace App\Http\Controllers;
use App\Models\UserProfile;
use App\Models\UserPreference;
use App\Models\OccupationOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller{
 public function index(){
     $id=Auth::id();
     $profile=UserProfile::firstOrCreate(['user_id'=>$id]);
     $preference=UserPreference::firstOrCreate(['user_id'=>$id]);
     $occupations=OccupationOption::query()->where('is_active',true)->orWhere('slug',$profile->occupation)->orderBy('label')->get();
     return view('modules.settings',compact('profile','preference','occupations'));
 }

 public function update(Request $r){
     $user=Auth::user();
     $profile=UserProfile::firstOrCreate(['user_id'=>$user->user_id]);
     $allowedOccupations=OccupationOption::query()->where('is_active',true)->pluck('slug');
     if($profile->occupation && !$allowedOccupations->contains($profile->occupation)){$allowedOccupations->push($profile->occupation);}
     $d=$r->validate([
         'full_name'=>'required|string|max:100',
         'occupation'=>['required',Rule::in($allowedOccupations->all())],
         'primary_goal'=>'nullable|string|max:150',
         'productive_start'=>'nullable|date_format:H:i',
         'productive_end'=>'nullable|date_format:H:i',
         'timezone'=>'required|string|max:50',
         'preferred_focus_duration'=>'required|integer|min:1|max:180',
         'preferred_break_duration'=>'required|integer|min:1|max:60',
         'reminder_enabled'=>'nullable|boolean',
         'reminder_time'=>'nullable|date_format:H:i',
         'daily_checkin_enabled'=>'nullable|boolean',
         'weekly_report_enabled'=>'nullable|boolean',
     ]);
     $user->full_name=$d['full_name'];
     $user->save();
     $profile->update(collect($d)->only(['occupation','primary_goal','productive_start','productive_end','timezone'])->all());
     $prefs=collect($d)->only(['preferred_focus_duration','preferred_break_duration','reminder_time'])->all();
     foreach(['reminder_enabled','daily_checkin_enabled','weekly_report_enabled'] as $key){$prefs[$key]=$r->boolean($key);}
     UserPreference::firstOrCreate(['user_id'=>$user->user_id])->update($prefs);
     return back()->with('status','Profil dan preferensi diperbarui.');
 }

 public function updateAvatar(Request $request)
 {
     $request->validate(['avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120']);
     $user = $request->user();
     $path = $request->file('avatar')->store('profile-photos', 'public');
     if ($user->avatar_path) {
         Storage::disk('public')->delete($user->avatar_path);
     }
     $user->avatar_path = $path;
     $user->save();

     return back()->with('status', 'Foto profil berhasil diperbarui.');
 }

 public function deleteAvatar(Request $request)
 {
     $user = $request->user();

     if ($user->avatar_path) {
         Storage::disk('public')->delete($user->avatar_path);
         $user->avatar_path = null;
         $user->save();
     }

     return back()->with('status', 'Foto profil berhasil dihapus.');
 }
}
