<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');               // App\Notifications\*
            $table->morphs('notifiable');         // user_id, user_type
            $table->text('data');                 // JSON payload
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();     // "First Answer", "Top Contributor"...
            $table->string('description');
            $table->string('icon', 50);           // emoji or icon name
            $table->string('color', 30)->default('navy');
            $table->string('criteria');           // e.g. "answers_count >= 1"
            $table->timestamps();
        });

        Schema::create('badge_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->timestamp('earned_at');
            $table->primary(['user_id', 'badge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badge_user');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('notifications');
    }
};
