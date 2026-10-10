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
            $table->string('Employee_Fname', 255);
            $table->string('Employee_Lname', 255);
            $table->string('phone', 10)->nullable();
            $table->string('email', 255)->unique();
            $table->string('password_hash', 255);
            $table->char('idRole', 4);
            $table->char('manager_id', 6)->nullable();
            $table->string('Gender', 255)->nullable();
            $table->string('Address', 255)->nullable();
            $table->char('Primary_Department_id', 6)->nullable();
            $table->string('card_id', 13)->nullable();
            $table->string('edit_by', 255)->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idRole')->references('idRole')->on('Role');
            $table->foreign('Primary_Department_id')->references('idDepartment')->on('Department');
            $table->foreign('manager_id')->references('idEmployee')->on('Employee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Employee');
    }
};
