<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {


            $table->char('idEmployee', 6)->primary();
            $table->string('employee_Fname');
            $table->string('employee_Lname');
            $table->string('phone');
            $table->string('email');
            $table->string('password');
            $table->string('gender');
            $table->string('address');
            $table->string('card_id');


            $table->char('idRole', 6);
            $table->foreign('idRole')
                ->references('idRole')
                ->on('Role')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->char('idTeam', 6);

            $table->foreign('idTeam')
                ->references('idTeam')
                ->on('Team')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->char('manager_idEmployee', 6)->nullable();
            $table->foreign('manager_idEmployee')
                ->references('idEmployee')
                ->on('employees')
                ->cascadeOnUpdate()
                ->nullOnDelete();
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};