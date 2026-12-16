<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notification_histories', function (Blueprint $table) {
            $table->id('history_id');
            $table->unsignedBigInteger('admin_user_id');
            $table->string('target', 20);
            $table->unsignedInteger('recipient_count');
            $table->string('notification_type', 30);
            $table->string('title', 150);
            $table->text('message');
            $table->timestamp('sent_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notification_histories');
    }
};
