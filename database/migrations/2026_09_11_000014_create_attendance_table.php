<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Attendance', function (Blueprint $table) {
            $table->char('idAttendance', 6)->primary();
            $table->char('idEmployee', 6);
            $table->date('Date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();

            $table->foreign('idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Attendance');
    }
};
