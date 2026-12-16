<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\ActivitySession;
use App\Models\DailyReview;
use App\Models\DigitalUsageLog;
use App\Models\User;
use App\Models\UserPreference;
use App\Models\UserProfile;
use App\Models\WellbeingCheckin;
use App\Services\MetricsService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RitmeDemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $alya = User::updateOrCreate(
                ['email' => 'alya@ritme.test'],
                [
                    'full_name' => 'Alya Pratama',
                    'password_hash' => Hash::make('password123'),
                    'role' => 'user',
                    'account_status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            UserProfile::updateOrCreate(
                ['user_id' => $alya->user_id],
                [
                    'occupation' => 'student',
                    'primary_goal' => 'Mengurangi stres dan membangun kebiasaan belajar yang seimbang',
                    'productive_start' => '09:00:00',
                    'productive_end' => '11:00:00',
                    'timezone' => 'Asia/Jakarta',
                ]
            );

            UserPreference::updateOrCreate(
                ['user_id' => $alya->user_id],
                [
                    'preferred_focus_duration' => 25,
                    'preferred_break_duration' => 5,
                    'reminder_enabled' => true,
                    'reminder_time' => '09:25:00',
                    'daily_checkin_enabled' => true,
                    'weekly_report_enabled' => true,
                ]
            );

            $categories = [
                'Study' => ['Belajar dan mengerjakan tugas', '#06B6D4'],
                'Rest' => ['Istirahat dan pemulihan', '#64748B'],
                'Personal' => ['Kegiatan pribadi', '#F59E0B'],
                'Exercise' => ['Olahraga dan aktivitas fisik', '#10B981'],
            ];
            $categoryIds = [];
            foreach ($categories as $name => [$description, $color]) {
                $categoryIds[$name] = ActivityCategory::firstOrCreate(
                    ['category_name' => $name],
                    ['description' => $description, 'color_code' => $color, 'is_active' => true]
                )->category_id;
            }

            $monday = Carbon::now('Asia/Jakarta')->startOfWeek(Carbon::MONDAY)->startOfDay();
            $weekdays = [
                ['Senin', 'Tentukan prioritas tugas minggu ini', 'cukup tenang', 4, 2, 3, 4, 4],
                ['Selasa', 'Lanjutkan tugas utama dan baca referensi', 'tenang', 4, 2, 4, 4, 4],
                ['Rabu', 'Evaluasi beban tugas dan sesuaikan target', 'sedikit lelah', 3, 3, 3, 3, 3],
                ['Kamis', 'Selesaikan bagian tugas yang mendekati tenggat', 'cukup fokus', 4, 3, 3, 4, 4],
                ['Jumat', 'Tinjau progres dan tutup tugas mingguan', 'lega', 5, 2, 4, 4, 5],
            ];

            $routines = [
                ['08:15', 'Persiapan belajar dan menentukan prioritas', 'Study', 30],
                ['09:00', 'Sesi fokus 1: mengerjakan tugas utama', 'Study', 25],
                ['09:25', 'Jeda napas dan minum air', 'Rest', 5],
                ['09:30', 'Sesi fokus 2: melanjutkan tugas', 'Study', 25],
                ['09:55', 'Istirahat dan peregangan tanpa layar', 'Rest', 15],
                ['10:10', 'Sesi fokus 3: membaca referensi', 'Study', 25],
                ['10:40', 'Sesi fokus 4: mencatat hasil belajar', 'Study', 25],
                ['11:05', 'Tinjau progres dan rapikan materi', 'Personal', 10],
                ['12:00', 'Makan siang dan istirahat', 'Rest', 60],
                ['16:00', 'Jalan santai atau olahraga ringan', 'Exercise', 30],
            ];

            foreach ($weekdays as $index => [$dayName, $achievement, $reflection, $mood, $stress, $energy, $sleep, $focus]) {
                $date = $monday->copy()->addDays($index);

                foreach ($routines as $routineIndex => [$time, $title, $category, $duration]) {
                    $start = $date->copy()->setTimeFromTimeString($time);
                    $key = "ritme-demo-{$date->toDateString()}-{$routineIndex}";
                    Activity::updateOrCreate(
                        ['user_id' => $alya->user_id, 'description' => $key],
                        [
                            'category_id' => $categoryIds[$category],
                            'title' => $title,
                            'description' => $key,
                            'priority' => $routineIndex === 1 ? 'high' : 'medium',
                            'complexity' => 'low',
                            'estimated_duration' => $duration,
                            'scheduled_start' => $start,
                            'scheduled_end' => $start->copy()->addMinutes($duration),
                            'deadline' => null,
                            'status' => $date->lt(Carbon::today('Asia/Jakarta')) ? 'completed' : 'pending',
                            'completed_at' => $date->lt(Carbon::today('Asia/Jakarta')) ? $start->copy()->addMinutes($duration) : null,
                        ]
                    );
                }

                WellbeingCheckin::updateOrCreate(
                    ['user_id' => $alya->user_id, 'checkin_date' => $date->toDateString()],
                    [
                        'mood_score' => $mood,
                        'stress_level' => $stress,
                        'energy_level' => $energy,
                        'sleep_quality' => $sleep,
                        'concentration_level' => $focus,
                        'personal_notes' => "{$reflection}; catatan simulasi untuk demo.",
                    ]
                );

                DailyReview::updateOrCreate(
                    ['user_id' => $alya->user_id, 'review_date' => $date->toDateString()],
                    [
                        'daily_achievement' => $achievement,
                        'daily_challenges' => 'Menjaga fokus saat notifikasi perangkat muncul.',
                        'wellbeing_reflection' => "Hari ini Alya merasa {$reflection}.",
                        'satisfaction_rating' => $mood,
                        'improvement_plan' => 'Aktifkan mode fokus dan ambil jeda sesuai jadwal.',
                    ]
                );

                foreach ([
                    ['Google Docs', 'productivity', 110],
                    ['YouTube', 'entertainment', 35],
                    ['WhatsApp', 'communication', 25],
                ] as [$app, $usageCategory, $minutes]) {
                    DigitalUsageLog::updateOrCreate(
                        [
                            'user_id' => $alya->user_id,
                            'application_name' => $app,
                            'usage_category' => $usageCategory,
                            'usage_date' => $date->toDateString(),
                        ],
                        ['duration_minutes' => $minutes]
                    );
                }

                foreach ([['focus', '09:00', 25, $focus], ['break', '09:25', 5, null], ['focus', '09:30', 25, $focus]] as [$type, $time, $minutes, $rating]) {
                    $start = $date->copy()->setTimeFromTimeString($time);
                    ActivitySession::updateOrCreate(
                        ['user_id' => $alya->user_id, 'session_type' => $type, 'started_at' => $start],
                        [
                            'activity_id' => null,
                            'ended_at' => $start->copy()->addMinutes($minutes),
                            'duration_minutes' => $minutes,
                            'focus_rating' => $rating,
                            'session_status' => 'completed',
                            'notes' => 'Sesi simulasi demo Ritme.',
                        ]
                    );
                }
            }

            $metrics = app(MetricsService::class);
            foreach (range(0, 4) as $dayOffset) {
                $metrics->syncDailyMetrics($alya->user_id, $monday->copy()->addDays($dayOffset)->toDateString());
            }
        });

        $this->command?->info('Data demo Ritme untuk Alya siap: profil, preferensi, jadwal Senin–Jumat, fokus, check-in, penggunaan digital, ulasan, dan metrik.');
    }
}
