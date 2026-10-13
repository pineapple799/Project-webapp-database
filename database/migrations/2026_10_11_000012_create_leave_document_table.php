<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('LeaveDocument', function (Blueprint $table) {
            $table->char('idLeaveDocument', 6)->primary();
            $table->string('file_name');
            $table->string('file_path');
            $table->char('LeaveRequest_idLeaveRequest', 6);
            $table->timestamps();                             // created_at แทน uploaded_at เดิม
            $table->softDeletes();

            $table->foreign('LeaveRequest_idLeaveRequest')->references('idLeaveRequest')->on('LeaveRequest')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->index('LeaveRequest_idLeaveRequest');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LeaveDocument');
    }
};
