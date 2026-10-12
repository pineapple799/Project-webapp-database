<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TaskSubmission', function (Blueprint $table) {

            $table->char('idTaskSubmission', 6)->primary();

            $table->char('TaskAssignment_idTaskAssignment', 6);

            $table->text('WorkSummary')->nullable();

            $table->string('Attachment')->nullable();

            $table->string('Status', 45)->default('Submitted');

            $table->timestamp('SubmittedAt')->nullable();

            $table->timestamps();

            $table->foreign('TaskAssignment_idTaskAssignment')
                ->references('idTaskAssignment')
                ->on('TaskAssignment')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TaskSubmission');
    }
};