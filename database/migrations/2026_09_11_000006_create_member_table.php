<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Member', function (Blueprint $table) {
            $table->char('idMember', 6)->primary();
            $table->char('Employee_idEmployee', 6);
            $table->char('Team_idTeam', 6);
            $table->date('Joined_at')->nullable();
            $table->date('Left_at')->nullable();
            $table->tinyInteger('Is_primary')->default(0);
            $table->timestamps();

            $table->foreign('Employee_idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('Team_idTeam')->references('idTeam')->on('Team')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Member');
    }
};
