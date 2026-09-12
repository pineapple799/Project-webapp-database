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
            $table->string('NameTask', 45);
            $table->string('Status', 45)->nullable();
            $table->char('idProject', 6);
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();

            $table->foreign('idProject')->references('idProject')->on('Project')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Task');
    }
};
