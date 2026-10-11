<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * แทนที่ create_users_table เดิมของ Laravel
 * ระบบ login ใช้ตาราง Employee อยู่แล้ว จึงไม่มีตาราง users / passkeys
 */
return new class extends Migration
{
    public function up(): void
    {
        // ใช้สำหรับ "ลืมรหัสผ่าน" (email = Employee.email)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->char('user_id', 6)->nullable()->index(); // = Employee.idEmployee (เช่น EMP003)
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
    }
};
