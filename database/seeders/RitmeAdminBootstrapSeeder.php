<?php

namespace Database\Seeders;

use App\Models\AdminAuditLog;
use App\Models\User;
use App\Models\UserPreference;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RitmeAdminBootstrapSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@ritme.id';

        if (User::where('email', $email)->exists()) {
            $this->command?->warn("Akun {$email} sudah ada; tidak ada perubahan.");
            return;
        }

        $admin = DB::transaction(function () use ($email) {
            $user = User::create([
                'full_name' => 'Raka Wijaya (Admin RITME)',
                'email' => $email,
                'password_hash' => Hash::make('password123'),
                'role' => 'admin',
                'account_status' => 'active',
                'email_verified_at' => now(),
            ]);

            UserProfile::create([
                'user_id' => $user->user_id,
                'occupation' => 'other',
                'primary_goal' => 'Mengelola operasional dan master data platform RITME',
                'productive_start' => '08:00:00',
                'productive_end' => '17:00:00',
                'timezone' => 'Asia/Jakarta',
            ]);

            UserPreference::create([
                'user_id' => $user->user_id,
                'preferred_focus_duration' => 45,
                'preferred_break_duration' => 10,
                'reminder_enabled' => true,
                'daily_checkin_enabled' => true,
                'weekly_report_enabled' => true,
            ]);

            return $user;
        });

        AdminAuditLog::create([
            'actor_user_id' => $admin->user_id,
            'action' => 'admin.bootstrap_created',
            'entity_name' => 'users',
            'entity_id' => $admin->user_id,
            'details' => ['email' => $admin->email, 'role' => 'admin'],
            'ip_address' => '127.0.0.1',
        ]);

        $this->command?->info("Akun admin berhasil dibuat: {$email}");
    }
}
