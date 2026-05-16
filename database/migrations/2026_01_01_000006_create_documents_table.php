<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_url');                          // Cloudinary URL
            $table->string('cloudinary_public_id');              // for deletion
            $table->string('file_type', 20);                     // pdf, ppt, doc, zip, image
            $table->unsignedBigInteger('file_size')->default(0); // bytes
            $table->unsignedBigInteger('downloads')->default(0);
            $table->unsignedBigInteger('vote_count')->default(0);
            $table->string('thumbnail_url')->nullable();         // Cloudinary auto-thumb
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
