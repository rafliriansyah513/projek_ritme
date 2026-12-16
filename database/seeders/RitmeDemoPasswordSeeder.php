<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RitmeDemoPasswordSeeder extends Seeder
{
    public function run(): void
    {
        $demoEmails = [
            'admin@ritme.test',
            'alya@ritme.test',
            'bima@ritme.test',
            'citra@ritme.test',
            'dimas@ritme.test',
        ];

        $updated = DB::table('users')
            ->whereIn('email', $demoEmails)
            ->update([
                'password_hash' => Hash::make('password123'),
                'updated_at' => now(),
            ]);

        $this->command->info("RitmeDemoPasswordSeeder: {$updated} user(s) updated.");
    }
}