<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ProjectTeam', function (Blueprint $table) {
            $table->char('idProjectTeam', 6)->primary();      // รูปแบบ PT0001
            $table->char('Project_idProject', 6);
            $table->char('Team_idTeam', 6);
            $table->string('Responsibility_type', 45)->nullable();
            $table->date('Start_date')->nullable();
            $table->date('End_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('Project_idProject')->references('idProject')->on('Project')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('Team_idTeam')->references('idTeam')->on('Team')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->index('Project_idProject');
            $table->index('Team_idTeam');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ProjectTeam');
    }
};
