<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occupation_options', function (Blueprint $table) {
            $table->id('occupation_option_id');
            $table->string('slug', 80)->unique();
            $table->string('label', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('occupation_options')->insert([
            ['slug' => 'student', 'label' => 'Mahasiswa / Pelajar', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'employee', 'label' => 'Karyawan', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'freelancer', 'label' => 'Pekerja Lepas', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'other', 'label' => 'Lainnya', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        if (DB::connection()->getDriverName() === 'sqlite') {
            Schema::table('user_profiles', function (Blueprint $table) {
                $table->string('occupation', 80)->default('other')->change();
            });
        } else {
            DB::statement("ALTER TABLE user_profiles MODIFY occupation VARCHAR(80) NOT NULL DEFAULT 'other'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::table('user_profiles')
                ->whereNotIn('occupation', ['student', 'employee', 'freelancer', 'other'])
                ->update(['occupation' => 'other']);
            Schema::table('user_profiles', function (Blueprint $table) {
                $table->enum('occupation', ['student', 'employee', 'freelancer', 'other'])->default('other')->change();
            });
        } else {
            DB::table('user_profiles')
                ->whereNotIn('occupation', ['student', 'employee', 'freelancer', 'other'])
                ->update(['occupation' => 'other']);
            DB::statement("ALTER TABLE user_profiles MODIFY occupation ENUM('student','employee','freelancer','other') NOT NULL DEFAULT 'other'");
        }

        Schema::dropIfExists('occupation_options');
    }
};
