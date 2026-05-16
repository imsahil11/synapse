<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();   // DSA, WEB, DBMS...
            $table->string('name');
            $table->string('color', 20)->default('navy'); // tailwind color key
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Many-to-many: users follow subjects
        Schema::create('subject_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_user');
        Schema::dropIfExists('subjects');
    }
};
