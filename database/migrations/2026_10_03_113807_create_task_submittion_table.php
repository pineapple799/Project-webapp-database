<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('taskSubmittion', function (Blueprint $table) {
        $table->id();

        $table->string('task_id');
        $table->string('user_id');

        $table->text('submission')->nullable();
        $table->string('file')->nullable();
        $table->string('file_url', 2048)->nullable();

        $table->string('status')->default('in_progress');
        $table->timestamp('submitted_at')->nullable();
        $table->timestamps();

        $table->foreign('task_id')
            ->references('idTask')->on('Task')
            ->onDelete('cascade');

        $table->foreign('user_id')
            ->references('idEmployee')->on('Employee')
            ->onDelete('cascade');

        $table->unique(['task_id', 'user_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('taskSubmittion');
}
};