<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('Project', 'Status')) {
            Schema::table('Project', function (Blueprint $table) {
                $table->string('Status', 45)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Status ถูกสร้างตั้งแต่ create_project_table
        // จึงไม่ลบใน migration นี้
    }
};