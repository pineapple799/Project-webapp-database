<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Project', function (Blueprint $table) {
            $table->dropColumn([
                'AssignedByEmployee_idEmployee',
                'ProjectleaderByEmployee_idEmployee'
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('Project', function (Blueprint $table) {
            $table->char('AssignedByEmployee_idEmployee', 6)->nullable();
            $table->char('ProjectleaderByEmployee_idEmployee', 6)->nullable();
        });
    }
};