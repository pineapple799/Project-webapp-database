<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ผูกกับ Member ตาม ER (Task <-> Member)
        Schema::create('TaskAssignment', function (Blueprint $table) {
            $table->string('idTaskAssignmentcol', 45)->primary();
            $table->char('idTask', 6);
            $table->char('idMember', 6);
            $table->char('AssignedByidEmployee', 6)->nullable();   // ใครมอบหมาย (ตาม ER)
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idTask')->references('idTask')->on('Task')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('idMember')->references('idMember')->on('Member')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('AssignedByidEmployee')->references('idEmployee')->on('Employee')
                ->nullOnDelete()->cascadeOnUpdate();

            // ไม่ใส่ unique(idTask, idMember) เพราะตารางนี้ใช้ soft delete
            // ตอนบันทึกควรใช้ updateOrCreate / withTrashed()->restore() เพื่อกัน assign ซ้ำ
            $table->index(['idTask', 'idMember']);
            $table->index('idMember');
            $table->index('AssignedByidEmployee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TaskAssignment');
    }
};
