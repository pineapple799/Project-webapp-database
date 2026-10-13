<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BasicDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Role (4 records)
        DB::table('Role')->insert([
            ['idRole' => 'R001', 'Role_name' => 'HR', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idRole' => 'R002', 'Role_name' => 'Team Leader', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idRole' => 'R003', 'Role_name' => 'Managing Director', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idRole' => 'R004', 'Role_name' => 'Employee', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
        ]);

        // ---- Department (5 records)
        DB::table('Department')->insert([
            ['idDepartment' => 'D001', 'DepartmentName' => 'Information Technology', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idDepartment' => 'D002', 'DepartmentName' => 'Human Resources', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idDepartment' => 'D003', 'DepartmentName' => 'Finance', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idDepartment' => 'D004', 'DepartmentName' => 'Marketing', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idDepartment' => 'D005', 'DepartmentName' => 'Operations', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
        ]);

        // ---- type_Leave (5 records)
        DB::table('type_Leave')->insert([
            ['idtype_Leave' => 'L01', 'Type_Leave_Name' => 'Annual Leave', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idtype_Leave' => 'L02', 'Type_Leave_Name' => 'Sick Leave', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idtype_Leave' => 'L03', 'Type_Leave_Name' => 'Personal Leave', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idtype_Leave' => 'L04', 'Type_Leave_Name' => 'Maternity Leave', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
            ['idtype_Leave' => 'L05', 'Type_Leave_Name' => 'Ordination Leave', 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00', 'deleted_at' => null],
        ]);

        // ---- Employee (11 records) — Password hashes are preserved from the original database, so the existing passwords can still be used to log in.
        DB::table('Employee')->insert([
            ['idEmployee' => 'EMP002', 'Employee_Fname' => 'Prasert', 'Employee_Lname' => 'Wongsawat', 'phone' => '0891000002', 'email' => 'md@md.com', 'password_hash' => '$2y$12$0SzqM5eqs2f2zo7vzFi.1.7zTcZnzLxRz5L25F7e0cRA.TgtwhTvK', 'idRole' => 'R003', 'manager_id' => null, 'Gender' => 'Male', 'Address' => 'Bangkok', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP001', 'Employee_Fname' => 'Suda', 'Employee_Lname' => 'Rakdee', 'phone' => '0891000001', 'email' => 'hr@hr.com', 'password_hash' => '$2y$12$juV7jIjrBB4lnVtKmqsPxOUSovX0dNDiGfIrGC6ObzMTXe5pHHHwK', 'idRole' => 'R001', 'manager_id' => 'EMP002', 'Gender' => 'Female', 'Address' => 'Bangkok', 'Primary_Department_id' => 'D002', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP003', 'Employee_Fname' => 'Nattapong', 'Employee_Lname' => 'Srisuk', 'phone' => '0891000003', 'email' => 'tl@tl.com', 'password_hash' => '$2y$12$YCsrfFJ4SHp1Wfeqr.7PNOnsL/XVngyHLOhmsbYMT11YlqQhIN45y', 'idRole' => 'R002', 'manager_id' => 'EMP002', 'Gender' => 'Male', 'Address' => 'Khon Kaen', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP008', 'Employee_Fname' => 'Somying', 'Employee_Lname' => 'Chaichana', 'phone' => '0891000008', 'email' => 'somying.c@testcorp.com', 'password_hash' => '$2y$12$3zBHhQt/NJPyv4hsMP9fnOj5Z2O8jlfwMGGsYwPb4sMgfu2eU4q8e', 'idRole' => 'R002', 'manager_id' => 'EMP002', 'Gender' => 'Female', 'Address' => 'Bangkok', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP004', 'Employee_Fname' => 'Kanya', 'Employee_Lname' => 'Boonmee', 'phone' => '0891000004', 'email' => 'emp@emp.com', 'password_hash' => '$2y$12$o78AnW4RWdB2g4iBdj.8oO.0nM7LLP1Eff3OgjCRTfeBsogqKcXny', 'idRole' => 'R004', 'manager_id' => 'EMP003', 'Gender' => 'Female', 'Address' => 'Khon Kaen', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP005', 'Employee_Fname' => 'Worawit', 'Employee_Lname' => 'Chaiyo', 'phone' => '0891000005', 'email' => 'worawit.c@testcorp.com', 'password_hash' => '$2y$12$0vMuz4G2SJdF3hpf6/LEFei6oXEedvOgTqfLXKjJN76T4CSIFJwsG', 'idRole' => 'R004', 'manager_id' => 'EMP003', 'Gender' => 'Male', 'Address' => 'Nong Khai', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP006', 'Employee_Fname' => 'Pimchanok', 'Employee_Lname' => 'Thongdee', 'phone' => '0891000006', 'email' => 'pimchanok.t@testcorp.com', 'password_hash' => '$2y$12$s90plnioNfK9FWRM3LE4X.lYk0XpSuYOqEV6b4TEpJd4ghB50R0jO', 'idRole' => 'R004', 'manager_id' => 'EMP003', 'Gender' => 'Female', 'Address' => 'Udon Thani', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP007', 'Employee_Fname' => 'Arthit', 'Employee_Lname' => 'Saengsri', 'phone' => '0891000007', 'email' => 'arthit.s@testcorp.com', 'password_hash' => '$2y$12$TGsjAf04N/o7wydu4AIbju/MKMezz05ISXN0fVmxU3LlCnV2TrSVy', 'idRole' => 'R004', 'manager_id' => 'EMP003', 'Gender' => 'Male', 'Address' => 'Khon Kaen', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP009', 'Employee_Fname' => 'Anurak', 'Employee_Lname' => 'Meechai', 'phone' => '0891000009', 'email' => 'anurak.m@testcorp.com', 'password_hash' => '$2y$12$orKsIUoSJprSRwACx81BIuc0KNlKRJDbbhrmj0o8f7Kt4sgAkRvPm', 'idRole' => 'R004', 'manager_id' => 'EMP008', 'Gender' => 'Male', 'Address' => 'Bangkok', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP010', 'Employee_Fname' => 'Ratchanee', 'Employee_Lname' => 'Pholsiri', 'phone' => '0891000010', 'email' => 'ratchanee.p@testcorp.com', 'password_hash' => '$2y$12$dABcjvuPX32YXO17fA4VmO3gpWRoGRvbM3Tw4L4wfhpmSz4lU0s9m', 'idRole' => 'R004', 'manager_id' => 'EMP008', 'Gender' => 'Female', 'Address' => 'Nonthaburi', 'Primary_Department_id' => 'D001', 'created_at' => '2026-01-02 09:00:00', 'updated_at' => '2026-01-02 09:00:00', 'deleted_at' => null],
            ['idEmployee' => 'EMP011', 'Employee_Fname' => '123', 'Employee_Lname' => '321', 'phone' => '000', 'email' => 'eiei@eiei.com', 'password_hash' => '$2y$12$JOpDVJYN5gI1ym8KLnfL1uX3eAm40TkVyL5/ne7AqFbome6ev9TxW', 'idRole' => 'R004', 'manager_id' => 'EMP001', 'Gender' => 'Male', 'Address' => '123456789', 'Primary_Department_id' => 'D004', 'created_at' => '2026-10-08 11:32:31', 'updated_at' => '2026-10-08 11:32:31', 'deleted_at' => null],
        ]);

        // ---- Team (3 records)
        DB::table('Team')->insert([
            ['idTeam' => 'T001', 'TeamName' => 'Web Development', 'Department_idDepartment' => 'D001', 'Employee_idLeader' => 'EMP003', 'created_at' => '2026-01-05 08:30:00', 'updated_at' => '2026-01-05 08:30:00', 'deleted_at' => null],
            ['idTeam' => 'T002', 'TeamName' => 'Mobile Development', 'Department_idDepartment' => 'D001', 'Employee_idLeader' => 'EMP003', 'created_at' => '2026-03-02 08:30:00', 'updated_at' => '2026-03-02 08:30:00', 'deleted_at' => null],
            ['idTeam' => 'T003', 'TeamName' => 'QA & Testing', 'Department_idDepartment' => 'D001', 'Employee_idLeader' => 'EMP008', 'created_at' => '2026-01-12 08:30:00', 'updated_at' => '2026-01-12 08:30:00', 'deleted_at' => null],
        ]);

        // ---- Member (9 records)
        DB::table('Member')->insert([
            ['idMember' => 'M001', 'Employee_idEmployee' => 'EMP004', 'Team_idTeam' => 'T001', 'Joined_at' => '2026-01-05', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-01-05 09:00:00', 'updated_at' => '2026-01-05 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M002', 'Employee_idEmployee' => 'EMP005', 'Team_idTeam' => 'T001', 'Joined_at' => '2026-01-05', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-01-05 09:00:00', 'updated_at' => '2026-01-05 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M003', 'Employee_idEmployee' => 'EMP006', 'Team_idTeam' => 'T001', 'Joined_at' => '2026-02-02', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-02-02 09:00:00', 'updated_at' => '2026-02-02 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M004', 'Employee_idEmployee' => 'EMP005', 'Team_idTeam' => 'T002', 'Joined_at' => '2026-03-02', 'Left_at' => null, 'Is_primary' => 0, 'created_at' => '2026-03-02 09:00:00', 'updated_at' => '2026-03-02 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M005', 'Employee_idEmployee' => 'EMP007', 'Team_idTeam' => 'T002', 'Joined_at' => '2026-03-02', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-03-02 09:00:00', 'updated_at' => '2026-03-02 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M006', 'Employee_idEmployee' => 'EMP009', 'Team_idTeam' => 'T003', 'Joined_at' => '2026-01-12', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-01-12 09:00:00', 'updated_at' => '2026-01-12 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M007', 'Employee_idEmployee' => 'EMP010', 'Team_idTeam' => 'T003', 'Joined_at' => '2026-01-12', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-01-12 09:00:00', 'updated_at' => '2026-01-12 09:00:00', 'deleted_at' => null],
            ['idMember' => 'M008', 'Employee_idEmployee' => 'EMP006', 'Team_idTeam' => 'T002', 'Joined_at' => '2026-03-02', 'Left_at' => '2026-08-31', 'Is_primary' => 0, 'created_at' => '2026-03-02 09:00:00', 'updated_at' => '2026-08-31 17:00:00', 'deleted_at' => null],
            ['idMember' => 'MB0011', 'Employee_idEmployee' => 'EMP011', 'Team_idTeam' => 'T002', 'Joined_at' => '2026-10-08', 'Left_at' => null, 'Is_primary' => 1, 'created_at' => '2026-10-08 11:32:31', 'updated_at' => '2026-10-08 11:32:31', 'deleted_at' => null],
        ]);

        // ---- Project (4 records)
        DB::table('Project')->insert([
            ['idProject' => 'P001', 'Project_name' => 'Company Website Redesign', 'Status' => 'In Progress', 'Description' => 'Redesign and develop the company website from the ground up', 'Deadline' => '2026-12-31', 'ProjectleaderByEmployee_idEmployee' => 'EMP003', 'created_at' => '2026-08-28 09:00:00', 'updated_at' => '2026-10-01 10:00:00', 'deleted_at' => null],
            ['idProject' => 'P002', 'Project_name' => 'Customer Mobile App', 'Status' => 'In Progress', 'Description' => 'Develop a mobile application for customers', 'Deadline' => '2027-01-31', 'ProjectleaderByEmployee_idEmployee' => 'EMP003', 'created_at' => '2026-09-10 09:00:00', 'updated_at' => '2026-10-06 15:00:00', 'deleted_at' => null],
            ['idProject' => 'P003', 'Project_name' => 'QA Automation Suite', 'Status' => 'In Progress', 'Description' => 'Automated testing system for software projects', 'Deadline' => null, 'ProjectleaderByEmployee_idEmployee' => 'EMP008', 'created_at' => '2026-08-25 09:00:00', 'updated_at' => '2026-10-09 08:56:19', 'deleted_at' => null],
            ['idProject' => 'P004', 'Project_name' => 'Legacy Intranet Migration', 'Status' => 'Completed', 'Description' => 'Migrate the legacy intranet to the new system', 'Deadline' => null, 'ProjectleaderByEmployee_idEmployee' => 'EMP003', 'created_at' => '2026-06-01 09:00:00', 'updated_at' => '2026-10-09 07:06:16', 'deleted_at' => null],
        ]);

        // ---- ProjectTeam (8 records)
        DB::table('ProjectTeam')->insert([
            ['idProjectTeam' => 'PT0001', 'Project_idProject' => 'P001', 'Team_idTeam' => 'T001', 'Responsibility_type' => 'Development', 'Start_date' => '2026-09-01', 'End_date' => '2026-12-31', 'created_at' => '2026-08-28 09:30:00', 'updated_at' => '2026-08-28 09:30:00', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0002', 'Project_idProject' => 'P001', 'Team_idTeam' => 'T003', 'Responsibility_type' => 'Testing', 'Start_date' => '2026-10-01', 'End_date' => '2026-12-31', 'created_at' => '2026-09-28 10:00:00', 'updated_at' => '2026-09-28 10:00:00', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0003', 'Project_idProject' => 'P002', 'Team_idTeam' => 'T001', 'Responsibility_type' => 'Design & Frontend', 'Start_date' => '2026-09-15', 'End_date' => '2027-01-31', 'created_at' => '2026-09-10 09:30:00', 'updated_at' => '2026-09-10 09:30:00', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0004', 'Project_idProject' => 'P002', 'Team_idTeam' => 'T002', 'Responsibility_type' => 'Development', 'Start_date' => '2026-09-15', 'End_date' => '2027-01-31', 'created_at' => '2026-09-10 09:30:00', 'updated_at' => '2026-09-10 09:30:00', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0005', 'Project_idProject' => 'P003', 'Team_idTeam' => 'T003', 'Responsibility_type' => 'Testing', 'Start_date' => '2026-09-01', 'End_date' => '2026-12-20', 'created_at' => '2026-08-25 09:30:00', 'updated_at' => '2026-08-25 09:30:00', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0006', 'Project_idProject' => 'P004', 'Team_idTeam' => 'T001', 'Responsibility_type' => 'Development', 'Start_date' => '2026-06-01', 'End_date' => '2026-09-30', 'created_at' => '2026-06-01 09:30:00', 'updated_at' => '2026-06-01 09:30:00', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0007', 'Project_idProject' => 'P004', 'Team_idTeam' => 'T002', 'Responsibility_type' => 'Main Team', 'Start_date' => '2026-10-09', 'End_date' => null, 'created_at' => '2026-10-09 07:06:16', 'updated_at' => '2026-10-09 07:06:16', 'deleted_at' => null],
            ['idProjectTeam' => 'PT0008', 'Project_idProject' => 'P003', 'Team_idTeam' => 'T002', 'Responsibility_type' => 'Main Team', 'Start_date' => '2026-10-09', 'End_date' => null, 'created_at' => '2026-10-09 08:56:19', 'updated_at' => '2026-10-09 08:56:19', 'deleted_at' => null],
        ]);

        // ---- Task (14 records)
        DB::table('Task')->insert([
            ['idTask' => 'TSK001', 'idProject' => 'P001', 'NameTask' => 'Requirement & Wireframe', 'Status' => 'In Progress', 'created_at' => '2026-08-29 09:00:00', 'updated_at' => '2026-09-25 16:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK002', 'idProject' => 'P001', 'NameTask' => 'Frontend Development', 'Status' => 'In Progress', 'created_at' => '2026-08-29 09:00:00', 'updated_at' => '2026-09-01 10:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK003', 'idProject' => 'P001', 'NameTask' => 'Backend API Development', 'Status' => 'In Progress', 'created_at' => '2026-08-29 09:00:00', 'updated_at' => '2026-09-01 10:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK004', 'idProject' => 'P001', 'NameTask' => 'Test Case Preparation', 'Status' => 'In Progress', 'created_at' => '2026-08-29 09:00:00', 'updated_at' => '2026-10-01 10:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK005', 'idProject' => 'P002', 'NameTask' => 'UI/UX Design', 'Status' => 'In Progress', 'created_at' => '2026-09-11 09:00:00', 'updated_at' => '2026-10-06 15:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK006', 'idProject' => 'P002', 'NameTask' => 'Mobile App Screens', 'Status' => 'In Progress', 'created_at' => '2026-09-11 09:00:00', 'updated_at' => '2026-09-16 10:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK007', 'idProject' => 'P002', 'NameTask' => 'API Integration', 'Status' => 'In Progress', 'created_at' => '2026-09-11 09:00:00', 'updated_at' => '2026-09-16 10:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK008', 'idProject' => 'P002', 'NameTask' => 'Release & Store Submission', 'Status' => 'In Progress', 'created_at' => '2026-09-11 09:00:00', 'updated_at' => '2026-09-11 09:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK009', 'idProject' => 'P003', 'NameTask' => 'Automation Framework Setup', 'Status' => 'Completed', 'created_at' => '2026-08-26 09:00:00', 'updated_at' => '2026-09-28 16:30:00', 'deleted_at' => null],
            ['idTask' => 'TSK010', 'idProject' => 'P003', 'NameTask' => 'Write Automated Test Scripts', 'Status' => 'In Progress', 'created_at' => '2026-08-26 09:00:00', 'updated_at' => '2026-09-02 10:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK011', 'idProject' => 'P003', 'NameTask' => 'CI Pipeline Integration', 'Status' => 'In Progress', 'created_at' => '2026-08-26 09:00:00', 'updated_at' => '2026-08-26 09:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK012', 'idProject' => 'P004', 'NameTask' => 'Data Migration', 'Status' => 'Completed', 'created_at' => '2026-06-02 09:00:00', 'updated_at' => '2026-08-28 16:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK013', 'idProject' => 'P004', 'NameTask' => 'Cut-over & Documentation', 'Status' => 'Completed', 'created_at' => '2026-06-02 09:00:00', 'updated_at' => '2026-09-26 17:00:00', 'deleted_at' => null],
            ['idTask' => 'TSK014', 'idProject' => 'P001', 'NameTask' => '123', 'Status' => 'Pending', 'created_at' => '2026-10-09 12:29:05', 'updated_at' => '2026-10-09 12:29:05', 'deleted_at' => null],
        ]);

        // ---- TaskAssignment (20 records)
        DB::table('TaskAssignment')->insert([
            ['idTaskAssignment' => 'TA0001', 'Task_idTask' => 'TSK001', 'Employee_idEmployee' => 'EMP004', 'created_at' => '2026-08-31 10:00:00', 'updated_at' => '2026-08-31 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0002', 'Task_idTask' => 'TSK001', 'Employee_idEmployee' => 'EMP005', 'created_at' => '2026-08-31 10:00:00', 'updated_at' => '2026-08-31 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0003', 'Task_idTask' => 'TSK002', 'Employee_idEmployee' => 'EMP005', 'created_at' => '2026-09-01 10:00:00', 'updated_at' => '2026-09-01 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0004', 'Task_idTask' => 'TSK002', 'Employee_idEmployee' => 'EMP006', 'created_at' => '2026-09-01 10:00:00', 'updated_at' => '2026-09-01 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0005', 'Task_idTask' => 'TSK003', 'Employee_idEmployee' => 'EMP004', 'created_at' => '2026-09-01 10:00:00', 'updated_at' => '2026-09-01 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0006', 'Task_idTask' => 'TSK004', 'Employee_idEmployee' => 'EMP009', 'created_at' => '2026-10-01 10:00:00', 'updated_at' => '2026-10-01 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0007', 'Task_idTask' => 'TSK004', 'Employee_idEmployee' => 'EMP010', 'created_at' => '2026-10-01 10:00:00', 'updated_at' => '2026-10-01 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0008', 'Task_idTask' => 'TSK005', 'Employee_idEmployee' => 'EMP004', 'created_at' => '2026-09-16 09:30:00', 'updated_at' => '2026-09-16 09:30:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0009', 'Task_idTask' => 'TSK005', 'Employee_idEmployee' => 'EMP005', 'created_at' => '2026-09-16 09:30:00', 'updated_at' => '2026-09-16 09:30:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0010', 'Task_idTask' => 'TSK006', 'Employee_idEmployee' => 'EMP006', 'created_at' => '2026-09-16 10:00:00', 'updated_at' => '2026-10-09 06:49:46', 'deleted_at' => '2026-10-09 06:49:46'],
            ['idTaskAssignment' => 'TA0011', 'Task_idTask' => 'TSK007', 'Employee_idEmployee' => 'EMP005', 'created_at' => '2026-09-16 10:00:00', 'updated_at' => '2026-09-16 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0012', 'Task_idTask' => 'TSK007', 'Employee_idEmployee' => 'EMP007', 'created_at' => '2026-09-16 10:00:00', 'updated_at' => '2026-09-16 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0013', 'Task_idTask' => 'TSK009', 'Employee_idEmployee' => 'EMP009', 'created_at' => '2026-09-02 09:30:00', 'updated_at' => '2026-09-02 09:30:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0014', 'Task_idTask' => 'TSK009', 'Employee_idEmployee' => 'EMP010', 'created_at' => '2026-09-02 09:30:00', 'updated_at' => '2026-09-02 09:30:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0015', 'Task_idTask' => 'TSK010', 'Employee_idEmployee' => 'EMP009', 'created_at' => '2026-09-02 10:00:00', 'updated_at' => '2026-09-02 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0016', 'Task_idTask' => 'TSK012', 'Employee_idEmployee' => 'EMP005', 'created_at' => '2026-06-03 10:00:00', 'updated_at' => '2026-06-03 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0017', 'Task_idTask' => 'TSK012', 'Employee_idEmployee' => 'EMP006', 'created_at' => '2026-06-03 10:00:00', 'updated_at' => '2026-06-03 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0018', 'Task_idTask' => 'TSK013', 'Employee_idEmployee' => 'EMP004', 'created_at' => '2026-06-03 10:00:00', 'updated_at' => '2026-06-03 10:00:00', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0019', 'Task_idTask' => 'TSK006', 'Employee_idEmployee' => 'EMP004', 'created_at' => '2026-10-09 06:49:46', 'updated_at' => '2026-10-09 06:49:46', 'deleted_at' => null],
            ['idTaskAssignment' => 'TA0020', 'Task_idTask' => 'TSK006', 'Employee_idEmployee' => 'EMP005', 'created_at' => '2026-10-09 06:50:28', 'updated_at' => '2026-10-09 06:50:28', 'deleted_at' => null],
        ]);

        // ---- LeaveRequest (8 records)
        DB::table('LeaveRequest')->insert([
            ['idLeaveRequest' => 'LR0001', 'start_date' => '2026-10-19', 'end_date' => '2026-10-21', 'reason' => 'Family vacation', 'Status' => 'Pending', 'idEmployee' => 'EMP004', 'type_Leave_idtype_Leave' => 'L01', 'hr_received_by' => null, 'hr_received_at' => null, 'reject_reason' => null, 'created_at' => '2026-10-06 14:20:00', 'updated_at' => '2026-10-06 14:20:00', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0002', 'start_date' => '2026-09-24', 'end_date' => '2026-09-25', 'reason' => 'Influenza', 'Status' => 'Approved', 'idEmployee' => 'EMP004', 'type_Leave_idtype_Leave' => 'L02', 'hr_received_by' => 'EMP001', 'hr_received_at' => '2026-09-24', 'reject_reason' => null, 'created_at' => '2026-09-24 08:10:00', 'updated_at' => '2026-09-24 10:30:00', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0003', 'start_date' => '2026-10-14', 'end_date' => '2026-10-14', 'reason' => 'Personal matters', 'Status' => 'Rejected', 'idEmployee' => 'EMP005', 'type_Leave_idtype_Leave' => 'L03', 'hr_received_by' => 'EMP001', 'hr_received_at' => '2026-10-07', 'reject_reason' => 'The project deadline is approaching. Please reschedule this leave to the following week.', 'created_at' => '2026-10-06 16:00:00', 'updated_at' => '2026-10-07 09:15:00', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0004', 'start_date' => '2026-11-02', 'end_date' => '2026-11-04', 'reason' => 'Annual vacation', 'Status' => 'Approved', 'idEmployee' => 'EMP003', 'type_Leave_idtype_Leave' => 'L01', 'hr_received_by' => 'EMP001', 'hr_received_at' => null, 'reject_reason' => null, 'created_at' => '2026-10-07 11:00:00', 'updated_at' => '2026-10-09 08:50:52', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0005', 'start_date' => '2026-10-06', 'end_date' => '2026-10-06', 'reason' => 'Migraine', 'Status' => 'Approved', 'idEmployee' => 'EMP009', 'type_Leave_idtype_Leave' => 'L02', 'hr_received_by' => 'EMP001', 'hr_received_at' => '2026-10-06', 'reject_reason' => null, 'created_at' => '2026-10-06 07:45:00', 'updated_at' => '2026-10-06 09:30:00', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0006', 'start_date' => '2026-10-12', 'end_date' => '2026-10-13', 'reason' => 'Family matters in another province', 'Status' => 'Approved', 'idEmployee' => 'EMP007', 'type_Leave_idtype_Leave' => 'L01', 'hr_received_by' => 'EMP001', 'hr_received_at' => '2026-10-05', 'reject_reason' => null, 'created_at' => '2026-10-02 10:00:00', 'updated_at' => '2026-10-05 10:00:00', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0007', 'start_date' => '2026-10-07', 'end_date' => '2026-10-17', 'reason' => '123', 'Status' => 'Approved', 'idEmployee' => 'EMP003', 'type_Leave_idtype_Leave' => 'L04', 'hr_received_by' => 'EMP001', 'hr_received_at' => null, 'reject_reason' => null, 'created_at' => '2026-10-08 11:00:18', 'updated_at' => '2026-10-08 11:00:44', 'deleted_at' => null],
            ['idLeaveRequest' => 'LR0008', 'start_date' => '2026-10-08', 'end_date' => '2026-10-08', 'reason' => 'asdads', 'Status' => 'Pending', 'idEmployee' => 'EMP003', 'type_Leave_idtype_Leave' => 'L01', 'hr_received_by' => null, 'hr_received_at' => null, 'reject_reason' => null, 'created_at' => '2026-10-09 12:26:44', 'updated_at' => '2026-10-09 12:26:44', 'deleted_at' => null],
        ]);

        // ---- LeaveDocument (2 records)
        DB::table('LeaveDocument')->insert([
            ['idLeaveDocument' => 'LD0001', 'file_name' => 'medical_certificate_EMP004.pdf', 'file_path' => '/storage/leave_docs/medical_certificate_EMP004.pdf', 'LeaveRequest_idLeaveRequest' => 'LR0002', 'created_at' => '2026-09-24 08:15:00', 'updated_at' => '2026-09-24 08:15:00', 'deleted_at' => null],
            ['idLeaveDocument' => 'LD0002', 'file_name' => 'medical_certificate_EMP009.pdf', 'file_path' => '/storage/leave_docs/medical_certificate_EMP009.pdf', 'LeaveRequest_idLeaveRequest' => 'LR0005', 'created_at' => '2026-10-06 07:50:00', 'updated_at' => '2026-10-06 07:50:00', 'deleted_at' => null],
        ]);

        // ---- Attendance (54 records)
        DB::table('Attendance')->insert([
            ['idAttendance' => 'AD0001', 'idEmployee' => 'EMP001', 'Date' => '2026-10-01', 'check_in' => '08:26:00', 'check_out' => '18:07:00', 'created_at' => '2026-10-01 08:26:00', 'updated_at' => '2026-10-01 18:07:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0002', 'idEmployee' => 'EMP002', 'Date' => '2026-10-01', 'check_in' => '08:31:00', 'check_out' => '17:18:00', 'created_at' => '2026-10-01 08:31:00', 'updated_at' => '2026-10-01 17:18:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0003', 'idEmployee' => 'EMP003', 'Date' => '2026-10-01', 'check_in' => '08:26:00', 'check_out' => '17:06:00', 'created_at' => '2026-10-01 08:26:00', 'updated_at' => '2026-10-01 17:06:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0004', 'idEmployee' => 'EMP004', 'Date' => '2026-10-01', 'check_in' => '08:26:00', 'check_out' => '17:20:00', 'created_at' => '2026-10-01 08:26:00', 'updated_at' => '2026-10-01 17:20:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0005', 'idEmployee' => 'EMP005', 'Date' => '2026-10-01', 'check_in' => '08:51:00', 'check_out' => '17:14:00', 'created_at' => '2026-10-01 08:51:00', 'updated_at' => '2026-10-01 17:14:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0006', 'idEmployee' => 'EMP006', 'Date' => '2026-10-01', 'check_in' => '08:25:00', 'check_out' => '17:13:00', 'created_at' => '2026-10-01 08:25:00', 'updated_at' => '2026-10-01 17:13:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0007', 'idEmployee' => 'EMP007', 'Date' => '2026-10-01', 'check_in' => '08:34:00', 'check_out' => '17:10:00', 'created_at' => '2026-10-01 08:34:00', 'updated_at' => '2026-10-01 17:10:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0008', 'idEmployee' => 'EMP008', 'Date' => '2026-10-01', 'check_in' => '08:49:00', 'check_out' => '17:11:00', 'created_at' => '2026-10-01 08:49:00', 'updated_at' => '2026-10-01 17:11:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0009', 'idEmployee' => 'EMP009', 'Date' => '2026-10-01', 'check_in' => '09:09:00', 'check_out' => '17:14:00', 'created_at' => '2026-10-01 09:09:00', 'updated_at' => '2026-10-01 17:14:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0010', 'idEmployee' => 'EMP010', 'Date' => '2026-10-01', 'check_in' => '08:49:00', 'check_out' => '17:17:00', 'created_at' => '2026-10-01 08:49:00', 'updated_at' => '2026-10-01 17:17:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0011', 'idEmployee' => 'EMP001', 'Date' => '2026-10-02', 'check_in' => '08:48:00', 'check_out' => '17:02:00', 'created_at' => '2026-10-02 08:48:00', 'updated_at' => '2026-10-02 17:02:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0012', 'idEmployee' => 'EMP002', 'Date' => '2026-10-02', 'check_in' => '08:39:00', 'check_out' => '18:02:00', 'created_at' => '2026-10-02 08:39:00', 'updated_at' => '2026-10-02 18:02:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0013', 'idEmployee' => 'EMP003', 'Date' => '2026-10-02', 'check_in' => '09:04:00', 'check_out' => '18:08:00', 'created_at' => '2026-10-02 09:04:00', 'updated_at' => '2026-10-02 18:08:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0014', 'idEmployee' => 'EMP004', 'Date' => '2026-10-02', 'check_in' => '08:48:00', 'check_out' => '17:11:00', 'created_at' => '2026-10-02 08:48:00', 'updated_at' => '2026-10-02 17:11:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0015', 'idEmployee' => 'EMP005', 'Date' => '2026-10-02', 'check_in' => '08:42:00', 'check_out' => '17:19:00', 'created_at' => '2026-10-02 08:42:00', 'updated_at' => '2026-10-02 17:19:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0016', 'idEmployee' => 'EMP006', 'Date' => '2026-10-02', 'check_in' => '08:59:00', 'check_out' => '17:05:00', 'created_at' => '2026-10-02 08:59:00', 'updated_at' => '2026-10-02 17:05:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0017', 'idEmployee' => 'EMP007', 'Date' => '2026-10-02', 'check_in' => '08:42:00', 'check_out' => '17:10:00', 'created_at' => '2026-10-02 08:42:00', 'updated_at' => '2026-10-02 17:10:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0018', 'idEmployee' => 'EMP008', 'Date' => '2026-10-02', 'check_in' => '09:02:00', 'check_out' => '17:01:00', 'created_at' => '2026-10-02 09:02:00', 'updated_at' => '2026-10-02 17:01:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0019', 'idEmployee' => 'EMP009', 'Date' => '2026-10-02', 'check_in' => '09:13:00', 'check_out' => '18:02:00', 'created_at' => '2026-10-02 09:13:00', 'updated_at' => '2026-10-02 18:02:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0020', 'idEmployee' => 'EMP010', 'Date' => '2026-10-02', 'check_in' => '08:45:00', 'check_out' => '17:20:00', 'created_at' => '2026-10-02 08:45:00', 'updated_at' => '2026-10-02 17:20:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0021', 'idEmployee' => 'EMP001', 'Date' => '2026-10-05', 'check_in' => '08:54:00', 'check_out' => '17:08:00', 'created_at' => '2026-10-05 08:54:00', 'updated_at' => '2026-10-05 17:08:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0022', 'idEmployee' => 'EMP002', 'Date' => '2026-10-05', 'check_in' => '08:59:00', 'check_out' => '18:18:00', 'created_at' => '2026-10-05 08:59:00', 'updated_at' => '2026-10-05 18:18:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0023', 'idEmployee' => 'EMP003', 'Date' => '2026-10-05', 'check_in' => '08:50:00', 'check_out' => '18:07:00', 'created_at' => '2026-10-05 08:50:00', 'updated_at' => '2026-10-05 18:07:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0024', 'idEmployee' => 'EMP004', 'Date' => '2026-10-05', 'check_in' => '09:05:00', 'check_out' => '18:02:00', 'created_at' => '2026-10-05 09:05:00', 'updated_at' => '2026-10-05 18:02:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0025', 'idEmployee' => 'EMP005', 'Date' => '2026-10-05', 'check_in' => '08:32:00', 'check_out' => '17:20:00', 'created_at' => '2026-10-05 08:32:00', 'updated_at' => '2026-10-05 17:20:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0026', 'idEmployee' => 'EMP006', 'Date' => '2026-10-05', 'check_in' => '08:52:00', 'check_out' => '17:12:00', 'created_at' => '2026-10-05 08:52:00', 'updated_at' => '2026-10-05 17:12:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0027', 'idEmployee' => 'EMP007', 'Date' => '2026-10-05', 'check_in' => '08:54:00', 'check_out' => '18:17:00', 'created_at' => '2026-10-05 08:54:00', 'updated_at' => '2026-10-05 18:17:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0028', 'idEmployee' => 'EMP008', 'Date' => '2026-10-05', 'check_in' => '09:01:00', 'check_out' => '17:17:00', 'created_at' => '2026-10-05 09:01:00', 'updated_at' => '2026-10-05 17:17:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0029', 'idEmployee' => 'EMP009', 'Date' => '2026-10-05', 'check_in' => '08:46:00', 'check_out' => '17:09:00', 'created_at' => '2026-10-05 08:46:00', 'updated_at' => '2026-10-05 17:09:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0030', 'idEmployee' => 'EMP010', 'Date' => '2026-10-05', 'check_in' => '08:54:00', 'check_out' => '17:08:00', 'created_at' => '2026-10-05 08:54:00', 'updated_at' => '2026-10-05 17:08:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0031', 'idEmployee' => 'EMP001', 'Date' => '2026-10-06', 'check_in' => '09:06:00', 'check_out' => '17:20:00', 'created_at' => '2026-10-06 09:06:00', 'updated_at' => '2026-10-06 17:20:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0032', 'idEmployee' => 'EMP002', 'Date' => '2026-10-06', 'check_in' => '08:57:00', 'check_out' => '17:04:00', 'created_at' => '2026-10-06 08:57:00', 'updated_at' => '2026-10-06 17:04:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0033', 'idEmployee' => 'EMP003', 'Date' => '2026-10-06', 'check_in' => '08:35:00', 'check_out' => '17:19:00', 'created_at' => '2026-10-06 08:35:00', 'updated_at' => '2026-10-06 17:19:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0034', 'idEmployee' => 'EMP004', 'Date' => '2026-10-06', 'check_in' => '08:26:00', 'check_out' => '17:11:00', 'created_at' => '2026-10-06 08:26:00', 'updated_at' => '2026-10-06 17:11:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0035', 'idEmployee' => 'EMP005', 'Date' => '2026-10-06', 'check_in' => '09:10:00', 'check_out' => '17:01:00', 'created_at' => '2026-10-06 09:10:00', 'updated_at' => '2026-10-06 17:01:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0036', 'idEmployee' => 'EMP006', 'Date' => '2026-10-06', 'check_in' => '08:30:00', 'check_out' => '17:15:00', 'created_at' => '2026-10-06 08:30:00', 'updated_at' => '2026-10-06 17:15:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0037', 'idEmployee' => 'EMP007', 'Date' => '2026-10-06', 'check_in' => '09:18:00', 'check_out' => '17:04:00', 'created_at' => '2026-10-06 09:18:00', 'updated_at' => '2026-10-06 17:04:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0038', 'idEmployee' => 'EMP008', 'Date' => '2026-10-06', 'check_in' => '08:35:00', 'check_out' => '18:16:00', 'created_at' => '2026-10-06 08:35:00', 'updated_at' => '2026-10-06 18:16:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0039', 'idEmployee' => 'EMP010', 'Date' => '2026-10-06', 'check_in' => '09:14:00', 'check_out' => '17:17:00', 'created_at' => '2026-10-06 09:14:00', 'updated_at' => '2026-10-06 17:17:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0040', 'idEmployee' => 'EMP001', 'Date' => '2026-10-07', 'check_in' => '08:37:00', 'check_out' => '18:12:00', 'created_at' => '2026-10-07 08:37:00', 'updated_at' => '2026-10-07 18:12:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0041', 'idEmployee' => 'EMP002', 'Date' => '2026-10-07', 'check_in' => '09:12:00', 'check_out' => '18:16:00', 'created_at' => '2026-10-07 09:12:00', 'updated_at' => '2026-10-07 18:16:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0042', 'idEmployee' => 'EMP003', 'Date' => '2026-10-07', 'check_in' => '08:40:00', 'check_out' => '17:02:00', 'created_at' => '2026-10-07 08:40:00', 'updated_at' => '2026-10-07 17:02:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0043', 'idEmployee' => 'EMP004', 'Date' => '2026-10-07', 'check_in' => '08:39:00', 'check_out' => '17:00:00', 'created_at' => '2026-10-07 08:39:00', 'updated_at' => '2026-10-07 17:00:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0044', 'idEmployee' => 'EMP005', 'Date' => '2026-10-07', 'check_in' => '08:28:00', 'check_out' => '17:02:00', 'created_at' => '2026-10-07 08:28:00', 'updated_at' => '2026-10-07 17:02:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0045', 'idEmployee' => 'EMP006', 'Date' => '2026-10-07', 'check_in' => '09:11:00', 'check_out' => '17:16:00', 'created_at' => '2026-10-07 09:11:00', 'updated_at' => '2026-10-07 17:16:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0046', 'idEmployee' => 'EMP007', 'Date' => '2026-10-07', 'check_in' => '08:56:00', 'check_out' => '17:17:00', 'created_at' => '2026-10-07 08:56:00', 'updated_at' => '2026-10-07 17:17:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0047', 'idEmployee' => 'EMP008', 'Date' => '2026-10-07', 'check_in' => '08:55:00', 'check_out' => '17:15:00', 'created_at' => '2026-10-07 08:55:00', 'updated_at' => '2026-10-07 17:15:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0048', 'idEmployee' => 'EMP009', 'Date' => '2026-10-07', 'check_in' => '09:07:00', 'check_out' => '17:03:00', 'created_at' => '2026-10-07 09:07:00', 'updated_at' => '2026-10-07 17:03:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0049', 'idEmployee' => 'EMP010', 'Date' => '2026-10-07', 'check_in' => '08:47:00', 'check_out' => '18:13:00', 'created_at' => '2026-10-07 08:47:00', 'updated_at' => '2026-10-07 18:13:00', 'deleted_at' => null],
            ['idAttendance' => 'AD0050', 'idEmployee' => 'EMP001', 'Date' => '2026-10-09', 'check_in' => '21:21:38', 'check_out' => '21:21:42', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['idAttendance' => 'AD0051', 'idEmployee' => 'EMP002', 'Date' => '2026-10-08', 'check_in' => '18:24:05', 'check_out' => '18:24:09', 'created_at' => '2026-10-08 18:24:05', 'updated_at' => '2026-10-08 18:24:09', 'deleted_at' => null],
            ['idAttendance' => 'AD0052', 'idEmployee' => 'EMP003', 'Date' => '2026-10-08', 'check_in' => '10:38:50', 'check_out' => '10:39:06', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['idAttendance' => 'AD0053', 'idEmployee' => 'EMP002', 'Date' => '2026-10-09', 'check_in' => '14:24:30', 'check_out' => '14:24:31', 'created_at' => '2026-10-09 14:24:30', 'updated_at' => '2026-10-09 14:24:31', 'deleted_at' => null],
            ['idAttendance' => 'AD0054', 'idEmployee' => 'EMP002', 'Date' => '2026-10-10', 'check_in' => '05:21:51', 'check_out' => '05:21:52', 'created_at' => '2026-10-10 05:21:51', 'updated_at' => '2026-10-10 05:21:52', 'deleted_at' => null],
        ]);

        // ---- Legacy taskSubmittion records are seeded only when the table exists (no MD migration creates it).
        if (Schema::hasTable('taskSubmittion')) {
            DB::table('taskSubmittion')->insert([
            ['idTaskSubmittion' => 'TS0001', 'task_id' => 'TSK001', 'user_id' => 'EMP004', 'submission' => '123', 'file' => 'task_submissions/MldpsuuYOckLV21vIWJJhvYARfJcErhozvEZelO6.jpg', 'file_url' => null, 'status' => 'submitted', 'submitted_at' => '2026-10-09', 'created_at' => '2026-10-09 13:55:02', 'updated_at' => '2026-10-09 13:55:16'],
            ['idTaskSubmittion' => 'TS0002', 'task_id' => 'TSK003', 'user_id' => 'EMP004', 'submission' => '222', 'file' => 'task_submissions/w0QJvKsSpYZLL3kHQ6krcdiRK556XkkneKORu9PN.png', 'file_url' => null, 'status' => 'submitted', 'submitted_at' => '2026-10-09', 'created_at' => '2026-10-09 13:57:27', 'updated_at' => '2026-10-09 13:57:27'],
            ['idTaskSubmittion' => 'TS0003', 'task_id' => 'TSK005', 'user_id' => 'EMP004', 'submission' => '3555', 'file' => 'task_submissions/mXYmtSkbZO6vRCiUv7ETL2OMWsBDKYjrTH24pnQQ.png', 'file_url' => null, 'status' => 'submitted', 'submitted_at' => '2026-10-09', 'created_at' => '2026-10-09 13:59:02', 'updated_at' => '2026-10-09 14:08:21'],
            ['idTaskSubmittion' => 'TS0004', 'task_id' => 'TSK013', 'user_id' => 'EMP004', 'submission' => '55', 'file' => 'task_submissions/r6WPB3ajIRmVRmjzA0yT7y2YT6WHg3Ds38MfZ1c0.png', 'file_url' => null, 'status' => 'submitted', 'submitted_at' => '2026-10-09', 'created_at' => '2026-10-09 14:00:19', 'updated_at' => '2026-10-09 14:00:19'],]
            );
        }
    }
}

