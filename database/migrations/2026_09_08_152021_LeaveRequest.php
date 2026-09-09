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
        //
        Schema::create('LeaveRequest', function (Blueprint $table) {
            $table->id('idLeaveRequest');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('reason');
            $table->string('status');
            $table->foreignId('idEmployee')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
