<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Task: เพิ่มคอลัมน์ Description และ Weight
        Schema::table('Task', function (Blueprint $table) {
            $table->string('Description', 500)->nullable();
            $table->integer('Weight')->nullable()->default(0);
        });

        // Project: ลบคอลัมน์ type_Project ที่ไม่ใช้แล้ว
        // (Process และ responsible_idEmployee ถูกจัดการไปแล้วใน 2026_09_23_042638_drop_prosess)
        Schema::table('Project', function (Blueprint $table) {
            $table->dropColumn('type_Project');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Project', function (Blueprint $table) {
            $table->string('type_Project', 45)->nullable();
        });

        Schema::table('Task', function (Blueprint $table) {
            $table->dropColumn([
                'Description',
                'Weight',
            ]);
        });
    }
};
