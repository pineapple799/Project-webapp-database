<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class LegacyDatabaseSeeder extends Seeder
{
    /**
     * Import the supplied business data while adapting legacy column names to
     * the current migrations. Running the seeder repeatedly updates the same
     * records instead of creating duplicates.
     */
    public function run(): void
    {
        $data = require database_path('seeders/data/legacy.php');

        DB::transaction(function () use ($data): void {
            $users = array_map(function (array $user): array {
                $user['password'] = Hash::make('1234');
                $user['remember_token'] = null;
                $user['two_factor_secret'] = null;
                $user['two_factor_recovery_codes'] = null;
                $user['two_factor_confirmed_at'] = null;

                return $user;
            }, $data['users']);

            $this->upsertRows('users', 'id', $users);
            $this->upsertRows('Role', 'idRole', $data['Role']);
            $this->upsertRows('Department', 'idDepartment', $data['Department']);
            $this->upsertRows('type_Leave', 'idtype_Leave', $data['type_Leave']);

            $employees = array_map(function (array $employee): array {
                $employee['gender'] = $employee['Gender'] ?? null;
                $employee['address'] = $employee['Address'] ?? null;
                $employee['password_hash'] = Hash::make('1234');

                unset($employee['Gender'], $employee['Address']);

                return $employee;
            }, $data['Employee']);

            $this->upsertRows('Employee', 'idEmployee', $employees);
            $this->upsertRows('Team', 'idTeam', $data['Team']);
            $this->upsertRows('Member', 'idMember', $data['Member']);
            $this->upsertRows('Project', 'idProject', $data['Project']);
            $projectTeams = array_map(function (array $projectTeam): array {
                if (preg_match('/^PT(\d+)$/', (string) $projectTeam['idProjectTeam'], $matches)) {
                    $projectTeam['idProjectTeam'] = 'PT'.str_pad($matches[1], 4, '0', STR_PAD_LEFT);
                }

                return $projectTeam;
            }, $data['ProjectTeam']);

            $this->upsertRows('ProjectTeam', 'idProjectTeam', $projectTeams);
            $this->upsertRows('Task', 'idTask', $data['Task']);

            $employeeByMember = collect($data['Member'])
                ->keyBy('idMember')
                ->map(fn (array $member): string => $member['Employee_idEmployee']);

            $assignments = array_map(function (array $assignment) use ($employeeByMember): array {
                return [
                    'idTaskAssignment' => $assignment['idTaskAssignmentcol'],
                    'Employee_idEmployee' => $employeeByMember->get($assignment['idMember']),
                    'Task_idTask' => $assignment['idTask'],
                    'created_at' => $assignment['created_at'] ?? null,
                    'updated_at' => $assignment['updated_at'] ?? null,
                    'deleted_at' => $assignment['deleted_at'] ?? null,
                ];
            }, $data['TaskAssignment']);

            $this->upsertRows('TaskAssignment', 'idTaskAssignment', $assignments);
            $this->upsertRows('LeaveRequest', 'idLeaveRequest', $data['LeaveRequest']);
            $this->upsertRows('Attendance', 'idAttendance', $data['Attendance']);
            $this->upsertRows('LeaveDocument', 'idLeaveDocument', $data['LeaveDocument']);
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function upsertRows(string $table, string $primaryKey, array $rows): void
    {
        if ($rows === [] || ! Schema::hasTable($table)) {
            return;
        }

        $columns = array_flip(Schema::getColumnListing($table));
        $rows = array_map(
            fn (array $row): array => array_intersect_key($row, $columns),
            $rows,
        );

        $updateColumns = array_values(array_diff(array_keys($rows[0]), [$primaryKey]));

        DB::table($table)->upsert($rows, [$primaryKey], $updateColumns);
    }
}
