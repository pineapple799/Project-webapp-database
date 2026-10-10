<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ลบ Description จาก Task ถ้ามี
        if (Schema::hasColumn('Task', 'Description')) {
            Schema::table('Task', function (Blueprint $table) {
                $table->dropColumn('Description');
            });
        }

        // ลบ AssignedByEmployee_idEmployee จาก TaskAssignment ถ้ามี
        if (Schema::hasColumn('TaskAssignment', 'AssignedByEmployee_idEmployee')) {
            Schema::table('TaskAssignment', function (Blueprint $table) {
                $table->dropColumn('AssignedByEmployee_idEmployee');
            });
        }
    }

    public function down(): void
    {
        // เอา Description กลับมาใน Task
        if (!Schema::hasColumn('Task', 'Description')) {
            Schema::table('Task', function (Blueprint $table) {
                $table->string('Description', 500)->nullable();
            });
        }

        // เอา AssignedByEmployee_idEmployee กลับมาใน TaskAssignment
        if (!Schema::hasColumn('TaskAssignment', 'AssignedByEmployee_idEmployee')) {
            Schema::table('TaskAssignment', function (Blueprint $table) {
                $table->char('AssignedByEmployee_idEmployee', 6)->nullable();
            });
        }
    }
};