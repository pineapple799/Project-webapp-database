<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('LeaveRequest', function (Blueprint $table) {
            $table->char('idLeaveRequest', 6)->primary();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('reason', 45)->nullable();
            $table->string('Status', 45)->default('Pending');
            $table->char('idEmployee', 6);
            $table->char('type_Leave_idtype_Leave', 3);
            $table->char('hr_received_by', 6)->nullable();
            $table->timestamp('hr_received_at')->nullable();
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();

            $table->foreign('idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('type_Leave_idtype_Leave')->references('idtype_Leave')->on('type_Leave')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('hr_received_by')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LeaveRequest');
    }
};
