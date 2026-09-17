<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TaskAssignment', function (Blueprint $table) {
            $table->char('idTaskAssignment', 6)->primary();
            $table->char('Employee_idEmployee', 6);
            $table->char('Task_idTask', 6);
            $table->timestamps();
            
            $table->foreign('Employee_idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('Task_idTask')->references('idTask')->on('Task')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TaskAssignment');
    }
};
