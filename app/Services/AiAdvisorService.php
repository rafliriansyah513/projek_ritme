<?php
namespace App\Services;
use App\Models\{DailyMetric,Activity,ActivitySession,DistractionLog,DigitalUsageLog,WellbeingCheckin,AiRecommendation};
class AiAdvisorService {
 public function generate(int $userId,string $date): ?AiRecommendation {
  $metric=DailyMetric::where('user_id',$userId)->whereDate('metric_date',$date)->first();
  $check=WellbeingCheckin::where('user_id',$userId)->whereDate('checkin_date',$date)->avg('stress_level');
  $activities=Activity::where('user_id',$userId)->whereDate('scheduled_start',$date)->where('status','!=','cancelled')->get();
  $sessionCount=ActivitySession::where('user_id',$userId)->whereDate('started_at',$date)->count();
  $social=DigitalUsageLog::where('user_id',$userId)->whereDate('usage_date',$date)->whereIn('usage_category',['social_media','entertainment'])->sum('duration_minutes');
  $distractions=DistractionLog::where('user_id',$userId)->whereDate('occurred_at',$date)->count();
  // Per BR-06, recommendations require at least a check-in or an activity session.
  if($check===null && $sessionCount===0) return null;
  $type='wellbeing';$priority='low';$title='Pertahankan ritme yang seimbang';$content='Pertahankan pola fokus dan jeda yang terasa nyaman hari ini.';$reason='Data hari ini menunjukkan kesempatan untuk menjaga kebiasaan yang sudah berjalan.';
  if(($check!==null && $check>=4) || (($metric?->total_focus_minutes ?? 0)>=120 && ($metric?->total_break_minutes ?? 0)<=15)){$type='rest';$priority='high';$title='Jadwalkan jeda pemulihan';$content='Ambil jeda singkat, minum air, dan lanjutkan aktivitas setelah tubuh terasa siap.';$reason='Tingkat stres tinggi atau fokus panjang dengan jeda terbatas.';}
  elseif($metric && $metric->total_activities>0 && $metric->task_completion_rate<50){$type='productivity';$priority=$metric->task_completion_rate<25?'high':'medium';$title='Pecah tugas menjadi langkah kecil';$content='Pilih satu tugas penting dan kerjakan dalam sesi fokus singkat.';$reason='Penyelesaian aktivitas masih di bawah setengah dari rencana.';}
  elseif($social>45 || $distractions>=5){$type='digital_habit';$priority='medium';$title='Kurangi gangguan digital';$content='Coba aktifkan mode senyap dan batasi aplikasi hiburan selama satu sesi fokus.';$reason='Waktu hiburan atau jumlah gangguan cukup tinggi.';}
  return AiRecommendation::create(['user_id'=>$userId,'recommendation_type'=>$type,'recommendation_title'=>$title,'recommendation_content'=>$content,'recommendation_reason'=>$reason,'priority'=>$priority,'source_date'=>$date,'model_name'=>'ritme-rules-v1','status'=>'pending','generated_at'=>now()]);
 }
}
