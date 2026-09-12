<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('type_Leave', function (Blueprint $table) {
            $table->char('idtype_Leave', 3)->primary();
            $table->string('Type_Leave_Name', 45);
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_Leave');
    }
};
