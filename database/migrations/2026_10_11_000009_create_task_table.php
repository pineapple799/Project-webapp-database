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
            $table->char('idProject', 6);
            $table->string('NameTask', 45);
            $table->string('Status', 45)->nullable();
            $table->integer('Weight')->nullable();            // น้ำหนักงาน ใช้คำนวณ progress ของโปรเจกต์
            $table->string('Description', 500)->nullable();   // ตาม ER
            $table->date('Deadline')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idProject')->references('idProject')->on('Project')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->index('idProject');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Task');
    }
};
