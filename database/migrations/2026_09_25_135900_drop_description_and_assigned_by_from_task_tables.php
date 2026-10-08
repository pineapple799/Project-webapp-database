<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ลบ Description จาก Task
        if (Schema::hasColumn('Task', 'Description')) {
            Schema::table('Task', function (Blueprint $table) {
                $table->dropColumn('Description');
            });
        }

        // ลบ AssignedByEmployee_idEmployee จาก TaskAssignment
        if (Schema::hasColumn('TaskAssignment', 'AssignedByEmployee_idEmployee')) {
            Schema::table('TaskAssignment', function (Blueprint $table) {
                $table->dropColumn('AssignedByEmployee_idEmployee');
            });
        }
    }

    public function down(): void
    {
        // เพิ่ม Description กลับเข้า Task
        if (!Schema::hasColumn('Task', 'Description')) {
            Schema::table('Task', function (Blueprint $table) {
                $table->string('Description', 500)->nullable();
            });
        }

        // เพิ่ม AssignedByEmployee_idEmployee กลับเข้า TaskAssignment
        if (!Schema::hasColumn('TaskAssignment', 'AssignedByEmployee_idEmployee')) {
            Schema::table('TaskAssignment', function (Blueprint $table) {
                $table->char('AssignedByEmployee_idEmployee', 6)->nullable();
            });
        }
    }
};