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
            $table->string('file_name', 255);
            $table->string('file_path', 255);
            $table->dateTime('uploaded_at')->nullable()->useCurrent();
            $table->char('LeaveRequest_idLeaveRequest', 6);
            $table->timestamps();

            $table->foreign('LeaveRequest_idLeaveRequest')->references('idLeaveRequest')->on('LeaveRequest')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LeaveDocument');
    }
};
