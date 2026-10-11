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
            $table->string('reason', 500)->nullable();
            $table->string('Status', 45)->default('Pending');
            $table->char('idEmployee', 6);
            $table->char('type_Leave_idtype_Leave', 3);
            $table->char('hr_received_by', 6)->nullable();    // ผู้พิจารณา (HR / MD)
            $table->dateTime('hr_received_at')->nullable();
            $table->text('reject_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('type_Leave_idtype_Leave')->references('idtype_Leave')->on('type_Leave')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('hr_received_by')->references('idEmployee')->on('Employee')
                ->nullOnDelete()->cascadeOnUpdate();

            $table->index('idEmployee');
            $table->index('type_Leave_idtype_Leave');
            $table->index('hr_received_by');
            $table->index('Status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LeaveRequest');
    }
};
