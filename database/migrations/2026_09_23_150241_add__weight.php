<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // เพิ่ม column ใน tasks
        Schema::table('ask', function (Blueprint $table) {
            $table->text('Description')->nullable();
            $table->decimal('Weight', 8, 2)->nullable();
        });

        // ลบ type_Project จาก Project
        Schema::table('Project', function (Blueprint $table) {
            $table->dropColumn('type_Project');
        });
    }

    public function down(): void
    {
        // เอา column ใน tasks กลับคืน
        Schema::table('Task', function (Blueprint $table) {
            $table->dropColumn(['Description', 'Weight']);
        });

        // เอา type_Project กลับคืน
        Schema::table('Project', function (Blueprint $table) {
            $table->string('type_Project')->nullable();
        });
    }
};
