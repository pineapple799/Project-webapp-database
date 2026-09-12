<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Role', function (Blueprint $table) {
            $table->char('idRole', 4)->primary();
            $table->string('Role_name', 45);
            $table->timestamp('createdAt')->nullable()->useCurrent();
            $table->timestamp('updatedAt')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('deleteAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Role');
    }
};
