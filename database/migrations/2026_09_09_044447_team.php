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
            $table->string('TeamName');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Team');
    }
};