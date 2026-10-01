<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'Attendance',
            'Department',
            'Employee',
            'Leavedocument',
            'LeaveRequest',
            'Member',
            'Project',
            'ProjectTeam',
            'Role',
            'Task',
            'Taskassignment',
            'Team',
            'type_leave',
            'User',
        ];

        foreach ($tables as $tableName) {

        if (Schema::hasTable($tableName) &&
            !Schema::hasColumn($tableName, 'deleted_at')) {

            Schema::table($tableName, function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }}

    public function down(): void
    {
        $tables = [
            'Attendance',
            'Department',
            'Employee',
            'Leavedocument',
            'LeaveRequest',
            'Member',
            'Project',
            'ProjectTeam',
            'Role',
            'Task',
            'Taskassignment',
            'Team',
            'type_leave',
            'User',
        ];

        foreach ($tables as $tableName) {

        if (Schema::hasTable($tableName) &&
            Schema::hasColumn($tableName, 'deleted_at')) {

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}};