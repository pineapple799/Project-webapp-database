<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('Project', 'responsible_idEmployee')) {
            Schema::table('Project', function (Blueprint $table) {
                $table->char('responsible_idEmployee', 6)->nullable();

                $table->foreign('responsible_idEmployee')
                    ->references('idEmployee')
                    ->on('Employee');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('Project', 'responsible_idEmployee')) {
            Schema::table('Project', function (Blueprint $table) {
                $table->dropForeign(['responsible_idEmployee']);
                $table->dropColumn('responsible_idEmployee');
            });
        }
    }
};