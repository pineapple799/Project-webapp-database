<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    use SoftDeletes;

    protected $table = 'Team';
    protected $primaryKey = 'idTeam';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idTeam',
        'TeamName',
        'Department_idDepartment',
        'Employee_idLeader',
    ];

    // แผนกที่ทีมสังกัด
    public function department()
    {
        return $this->belongsTo(Department::class, 'Department_idDepartment', 'idDepartment');
    }

    // หัวหน้าทีม
    public function leader()
    {
        return $this->belongsTo(Employee::class, 'Employee_idLeader', 'idEmployee');
    }

    // สมาชิกในทีม (ผ่านตาราง Member)
    public function members()
    {
        return $this->hasMany(Member::class, 'Team_idTeam', 'idTeam');
    }

    // พนักงานทั้งหมดในทีม (many-to-many ผ่าน Member)
    public function employees()
    {
        return $this->belongsToMany(
            Employee::class,
            'Member',
            'Team_idTeam',
            'Employee_idEmployee'
        )->withPivot(['idMember', 'Joined_at', 'Left_at', 'Is_primary']);
    }

    // การมอบหมายทีมให้กับโปรเจกต์ต่างๆ
    public function projectTeams()
    {
        return $this->hasMany(ProjectTeam::class, 'Team_idTeam', 'idTeam');
    }

    // โปรเจกต์ทั้งหมดที่ทีมนี้รับผิดชอบ (many-to-many ผ่าน ProjectTeam)
    public function projects()
    {
        return $this->belongsToMany(
            Project::class,
            'ProjectTeam',
            'Team_idTeam',
            'Project_idProject'
        )->withPivot(['idProjectTeam', 'Responsibility_type', 'Start_date', 'End_date']);
    }
}