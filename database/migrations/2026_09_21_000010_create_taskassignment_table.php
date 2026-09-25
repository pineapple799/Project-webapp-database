<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TaskAssignment', function (Blueprint $table) {
            $table->string('idTaskAssignmentcol', 45)->primary();
            $table->char('idTask', 6);
            $table->char('idMember', 6);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idTask')->references('idTask')->on('Task');
            $table->foreign('idMember')->references('idMember')->on('Member');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TaskAssignment');
    }
};
