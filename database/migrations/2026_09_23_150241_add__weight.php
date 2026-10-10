<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // เพิ่ม Description เฉพาะถ้ายังไม่มี
        if (!Schema::hasColumn('Task', 'Description')) {
            Schema::table('Task', function (Blueprint $table) {
                $table->text('Description')->nullable();
            });
        }

        // Weight มีอยู่แล้วใน create_task_table
        // ไม่ต้องเพิ่มซ้ำ

        // ลบ type_Project จาก Project
        if (Schema::hasColumn('Project', 'type_Project')) {
            Schema::table('Project', function (Blueprint $table) {
                $table->dropColumn('type_Project');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('Task', 'Description')) {
            Schema::table('Task', function (Blueprint $table) {
                $table->dropColumn('Description');
            });
        }

        // Weight ไม่ลบ เพราะไม่ได้สร้างใน migration นี้

        if (!Schema::hasColumn('Project', 'type_Project')) {
            Schema::table('Project', function (Blueprint $table) {
                $table->string('type_Project', 255)->nullable();
            });
        }
    }
};