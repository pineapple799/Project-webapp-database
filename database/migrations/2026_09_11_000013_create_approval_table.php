<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Approval', function (Blueprint $table) {
            $table->char('idApproval', 6)->primary();
            $table->char('Employee_idEmployee', 6);
            $table->timestamp('Decision_at')->nullable();
            $table->string('Comment', 500)->nullable();
            $table->char('LeaveRequest_idLeaveRequest', 6);
            $table->string('Status', 45)->nullable();
            $table->timestamps();

            $table->foreign('Employee_idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('LeaveRequest_idLeaveRequest')->references('idLeaveRequest')->on('LeaveRequest')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Approval');
    }
};
