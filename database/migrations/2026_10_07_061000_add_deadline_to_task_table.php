<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Task', function (Blueprint $table) {
            $table->date('Deadline')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('Task', function (Blueprint $table) {
            $table->dropColumn('Deadline');
        });
    }
};
