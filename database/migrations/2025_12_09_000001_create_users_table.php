<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // $table->id();
            // $table->string('name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            // $table->string('email')->unique();
            // $table->string('password');
            $table->string('phone')->nullable();
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->string('employee_id')->nullable();
            // $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            // $table->timestamp('email_verified_at')->nullable();
            // $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('first_name');
            $table->dropColumn('last_name');
            // $table->dropColumn('email');
            // $table->dropColumn('password');
            $table->dropColumn('phone');
            $table->dropColumn('department');
            $table->dropColumn('position');
            $table->dropColumn('employee_id');
            // $table->dropColumn('avatar');
            $table->dropColumn('is_active');
            $table->dropColumn('last_login_at');
            $table->dropColumn('last_login_ip');
            // $table->dropColumn('email_verified_at');
            // $table->dropTimestamps();
            $table->dropSoftDeletes();
        });
    }
};
