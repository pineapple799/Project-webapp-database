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
            $table->string('type_Project', 45)->nullable();
            $table->integer('Process')->nullable();
            $table->string('Description', 500)->nullable();
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Project');
    }
};
