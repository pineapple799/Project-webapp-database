<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Task
        Schema::table('Task', function (Blueprint $table) {
            $table->string('Description', 500)->nullable();
        });

        // TaskAssignment
        Schema::table('TaskAssignment', function (Blueprint $table) {
            $table->char('AssignedByEmployee_idEmployee', 6)->nullable();
        });
    }

    public function down(): void
    {
        // Task
        Schema::table('Task', function (Blueprint $table) {
            $table->dropColumn('Description');
        });

        // TaskAssignment
        Schema::table('TaskAssignment', function (Blueprint $table) {
            $table->dropColumn('AssignedByEmployee_idEmployee');
        });
    }
};