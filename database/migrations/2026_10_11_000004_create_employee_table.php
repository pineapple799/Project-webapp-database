<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Employee', function (Blueprint $table) {
            $table->char('idEmployee', 6)->primary();
            $table->string('Employee_Fname', 45);
            $table->string('Employee_Lname', 45);
            $table->string('phone', 10)->nullable();
            $table->string('email')->unique();
            $table->string('password_hash');
            $table->char('idRole', 4);
            $table->char('manager_id', 6)->nullable();        // สายบังคับบัญชา (ใช้ในสายอนุมัติ)
            $table->string('Gender', 45)->nullable();         // G/A ตัวใหญ่ตาม ER
            $table->string('Address')->nullable();
            $table->char('Primary_Department_id', 6);
            $table->string('card_id', 45)->nullable();
            $table->string('edit_by', 45)->nullable();        // idEmployee ของผู้แก้ไขล่าสุด
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idRole')->references('idRole')->on('Role')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('manager_id')->references('idEmployee')->on('Employee')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('Primary_Department_id')->references('idDepartment')->on('Department')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->index('idRole');
            $table->index('manager_id');
            $table->index('Primary_Department_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Employee');
    }
};
