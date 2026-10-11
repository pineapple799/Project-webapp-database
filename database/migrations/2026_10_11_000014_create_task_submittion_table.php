<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // คงชื่อตาราง/คอลัมน์เดิมไว้ เพราะโค้ดส่วนส่งงานใช้อยู่
        Schema::create('taskSubmittion', function (Blueprint $table) {
            $table->char('idTaskSubmittion', 6)->primary();
            $table->char('task_id', 6);
            $table->char('user_id', 6);                       // = Employee.idEmployee ของผู้ส่งงาน
            $table->text('submission')->nullable();
            $table->string('file')->nullable();
            $table->string('file_url')->nullable();
            $table->string('status', 45)->default('in_progress');
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('task_id')->references('idTask')->on('Task')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('user_id')->references('idEmployee')->on('Employee')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->index('task_id');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taskSubmittion');
    }
};
