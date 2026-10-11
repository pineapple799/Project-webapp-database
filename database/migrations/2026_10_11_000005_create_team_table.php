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
            $table->char('Department_idDepartment', 6);
            $table->char('Employee_idLeader', 6);
            $table->char('CreatedByidEmployee', 6)->nullable();   // ทีมนี้สร้างโดยใคร
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('Department_idDepartment')->references('idDepartment')->on('Department')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('Employee_idLeader')->references('idEmployee')->on('Employee')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('CreatedByidEmployee')->references('idEmployee')->on('Employee')
                ->nullOnDelete()->cascadeOnUpdate();

            $table->index('Department_idDepartment');
            $table->index('Employee_idLeader');
            $table->index('CreatedByidEmployee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Team');
    }
};
