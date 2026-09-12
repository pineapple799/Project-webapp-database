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
            $table->string('email', 45)->unique();
            $table->string('password_hash', 255);
            $table->char('idRole', 4);
            $table->char('manager_id', 6)->nullable();
            $table->char('Primary_Department_id', 6);
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();

            $table->foreign('idRole')->references('idRole')->on('Role')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('manager_id')->references('idEmployee')->on('Employee')
                ->cascadeOnUpdate()->nullOnDelete();
            $table->foreign('Primary_Department_id')->references('idDepartment')->on('Department')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('Employee', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
        });
        Schema::dropIfExists('Employee');
    }
};
