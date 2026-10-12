<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Project', function (Blueprint $table) {
            $table->char('idProject', 6)->primary();
            $table->string('Project_name', 45);
            $table->string('Status', 45)->nullable();
            $table->string('Description', 500)->nullable();
            $table->date('Deadline')->nullable();
            // หัวหน้าโปรเจกต์ = มอบหมายให้ใคร (dashboard ของ Team Leader ใช้คอลัมน์นี้)
            $table->char('ProjectleaderByEmployee_idEmployee', 6)->nullable();
            // มอบหมายโดยใคร (เช่น MD) — AssignedByidEmployee ตาม ER
            $table->char('AssignedByidEmployee', 6)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('ProjectleaderByEmployee_idEmployee')->references('idEmployee')->on('Employee')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('AssignedByidEmployee')->references('idEmployee')->on('Employee')
                ->nullOnDelete()->cascadeOnUpdate();

            $table->index('ProjectleaderByEmployee_idEmployee');
            $table->index('AssignedByidEmployee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Project');
    }
};
