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
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idEmployee')->references('idEmployee')->on('Employee')
                ->cascadeOnDelete()->cascadeOnUpdate();

            // 1 คน เช็กอินได้ 1 แถวต่อวัน
            $table->unique(['idEmployee', 'Date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Attendance');
    }
};
