<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Task', function (Blueprint $table) {
            $table->char('idTask', 6)->primary();
            $table->string('NameTask', 255);
            $table->string('Status', 255)->nullable();
            $table->integer('Weight')->nullable();
            $table->char('idProject', 6);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idProject')->references('idProject')->on('Project');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Task');
    }
};
