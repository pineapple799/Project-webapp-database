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
            $table->string('TeamName', 255);
            $table->char('Department_idDepartment', 6);
            $table->char('Employee_idLeader', 6);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('Department_idDepartment')->references('idDepartment')->on('Department');
            $table->foreign('Employee_idLeader')->references('idEmployee')->on('Employee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Team');
    }
};
