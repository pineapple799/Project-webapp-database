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
            $table->string('Project_name', 255);
            $table->string('type_Project', 255)->nullable();
            $table->string('Status', 45)->nullable();
            $table->string('Description', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Project');
    }
};
