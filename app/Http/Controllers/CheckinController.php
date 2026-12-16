<?php
namespace App\Http\Controllers;

use App\Models\WellbeingCheckin;
use App\Services\MetricsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckinController extends Controller
{
    public function index(Request $request) {
        $date = Carbon::parse($request->query('date', today()->toDateString()))->toDateString();
        return view('modules.checkin', ['date'=>$date, 'rows'=>WellbeingCheckin::where('user_id',Auth::id())->orderByDesc('checkin_date')->orderByDesc('checkin_id')->get(), 'selected'=>WellbeingCheckin::where('user_id',Auth::id())->whereDate('checkin_date',$date)->latest('checkin_id')->first()]);
    }
    public function store(Request $request, MetricsService $metrics) {
        $data=$request->validate(['mood_score'=>'required|integer|min:1|max:5','stress_level'=>'required|integer|min:1|max:5','energy_level'=>'required|integer|min:1|max:5','sleep_quality'=>'required|integer|min:1|max:5','concentration_level'=>'required|integer|min:1|max:5','personal_notes'=>'nullable|string|max:5000','checkin_date'=>'required|date']);
        $data['user_id']=Auth::id(); $row=WellbeingCheckin::create($data); $metrics->syncDailyMetrics(Auth::id(),$row->checkin_date->toDateString());
        return redirect()->route('checkin.index',['date'=>$data['checkin_date']])->with('status','Check-in tersimpan dan dashboard diperbarui.');
    }
    public function destroy(int $checkin_id, MetricsService $metrics) {
        $row=WellbeingCheckin::where('user_id',Auth::id())->where('checkin_id',$checkin_id)->firstOrFail(); $date=$row->checkin_date->toDateString(); $row->delete(); $metrics->syncDailyMetrics(Auth::id(),$date);
        return redirect()->route('checkin.index',['date'=>$date])->with('status','Check-in dihapus.');
    }
}
