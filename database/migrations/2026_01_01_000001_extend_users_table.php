<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('name');
            $table->string('avatar')->nullable()->after('email');
            $table->string('google_id')->nullable()->after('password');
            $table->text('bio')->nullable()->after('google_id');
            $table->enum('year', ['1st', '2nd', '3rd', '4th', 'Faculty', 'Alumni'])->nullable()->after('bio');
            $table->string('department')->nullable()->after('year');
            $table->unsignedBigInteger('reputation')->default(0)->after('department');
            $table->boolean('onboarded')->default(false)->after('reputation');
            $table->enum('role', ['user', 'admin', 'moderator'])->default('user')->after('onboarded');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username','avatar','google_id','bio','year','department','reputation','onboarded','role']);
        });
    }
};
