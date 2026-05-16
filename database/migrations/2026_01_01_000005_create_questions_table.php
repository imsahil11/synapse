<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('body');
            $table->boolean('is_answered')->default(false);
            $table->unsignedBigInteger('accepted_answer_id')->nullable(); // set after answers table exists
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('vote_count')->default(0);
            $table->timestamps();

            $table->index(['is_answered', 'vote_count']);
        });

        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_accepted')->default(false);
            $table->unsignedBigInteger('vote_count')->default(0);
            $table->timestamps();
        });

        // Now add the FK for accepted_answer_id
        Schema::table('questions', function (Blueprint $table) {
            $table->foreign('accepted_answer_id')->references('id')->on('answers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['accepted_answer_id']);
        });
        Schema::dropIfExists('answers');
        Schema::dropIfExists('questions');
    }
};
