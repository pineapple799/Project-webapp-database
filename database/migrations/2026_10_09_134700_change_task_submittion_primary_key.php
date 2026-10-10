<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taskSubmittion_new', function (Blueprint $table) {
            $table->string('idTaskSubmittion', 10)->primary();
            $table->string('task_id');
            $table->string('user_id');
            $table->text('submission')->nullable();
            $table->string('file')->nullable();
            $table->string('file_url')->nullable();
            $table->string('status')->default('in_progress');
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('task_id')
                ->references('idTask')
                ->on('Task')
                ->cascadeOnDelete();

            $table->foreign('user_id')
                ->references('idEmployee')
                ->on('Employee')
                ->cascadeOnDelete();
        });

        $rows = DB::table('taskSubmittion')
            ->orderBy('id')
            ->get();

        foreach ($rows as $index => $row) {
            DB::table('taskSubmittion_new')->insert([
                'idTaskSubmittion' => 'TS' . str_pad(
                    (string) ($index + 1),
                    4,
                    '0',
                    STR_PAD_LEFT
                ),
                'task_id' => $row->task_id,
                'user_id' => $row->user_id,
                'submission' => $row->submission,
                'file' => $row->file,
                'file_url' => $row->file_url,
                'status' => $row->status,
                'submitted_at' => $row->submitted_at,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        Schema::drop('taskSubmittion');
        Schema::rename('taskSubmittion_new', 'taskSubmittion');
    }

    public function down(): void
    {
        Schema::create('taskSubmittion_old', function (Blueprint $table) {
            $table->id();
            $table->string('task_id');
            $table->string('user_id');
            $table->text('submission')->nullable();
            $table->string('file')->nullable();
            $table->string('file_url')->nullable();
            $table->string('status')->default('in_progress');
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('task_id')
                ->references('idTask')
                ->on('Task')
                ->cascadeOnDelete();

            $table->foreign('user_id')
                ->references('idEmployee')
                ->on('Employee')
                ->cascadeOnDelete();
        });

        $rows = DB::table('taskSubmittion')
            ->orderBy('idTaskSubmittion')
            ->get();

        foreach ($rows as $index => $row) {
            DB::table('taskSubmittion_old')->insert([
                'id' => $index + 1,
                'task_id' => $row->task_id,
                'user_id' => $row->user_id,
                'submission' => $row->submission,
                'file' => $row->file,
                'file_url' => $row->file_url,
                'status' => $row->status,
                'submitted_at' => $row->submitted_at,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        Schema::drop('taskSubmittion');
        Schema::rename('taskSubmittion_old', 'taskSubmittion');
    }
};