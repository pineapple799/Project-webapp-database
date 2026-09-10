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
    Schema::create('Department', function (Blueprint $table) {
        $table->char('idDepartment', 6)->primary();
        $table->string('DepartmentName', 45);
    });
}

public function down(): void
{
    Schema::dropIfExists('Department');
}
};
