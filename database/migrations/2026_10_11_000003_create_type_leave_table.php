<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Type_Leave', function (Blueprint $table) {
            $table->char('idtype_Leave', 3)->primary();
            $table->string('Type_Leave_Name', 45);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Type_Leave');
    }
};
