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
            $table->string('reason', 255)->nullable();
            $table->string('Status', 255)->nullable();
            $table->char('idEmployee', 6);
            $table->char('type_Leave_idtype_Leave', 3);
            $table->char('hr_received_by', 6)->nullable();
            $table->timestamp('hr_received_at')->nullable();
            $table->string('hr_received_reason', 255)->nullable();
            $table->char('Approval', 6)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idEmployee')->references('idEmployee')->on('Employee');
            $table->foreign('type_Leave_idtype_Leave')->references('idtype_Leave')->on('type_Leave');
            $table->foreign('hr_received_by')->references('idEmployee')->on('Employee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LeaveRequest');
    }
};
