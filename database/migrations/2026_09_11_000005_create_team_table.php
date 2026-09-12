<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Team', function (Blueprint $table) {
            $table->char('idTeam', 6)->primary();
            $table->string('TeamName', 45);
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();
            $table->char('Department_idDepartment', 6);
            $table->char('Employee_idLeader', 6);

            $table->foreign('Department_idDepartment')->references('idDepartment')->on('Department')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('Employee_idLeader')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Team');
    }
};
