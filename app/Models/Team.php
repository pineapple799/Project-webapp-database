<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($team) {
            if (! empty($team->idTeam)) {
                return;
            }

            DB::transaction(function () use ($team) {
                $latest = self::withTrashed()
                    ->orderBy('idTeam', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'TM0001';
                } else {
                    $number = (int) substr($latest->idTeam, 2);
                    $newId = 'TM'.str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }

                $team->idTeam = $newId;
            });
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'Department_idDepartment', 'idDepartment');
    }

    public function leader()
    {
        return $this->belongsTo(Employee::class, 'Employee_idLeader', 'idEmployee');
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'Team_idTeam', 'idTeam');
    }

    public function employees()
    {
        return $this->belongsToMany(
            Employee::class,
            'Member',
            'Team_idTeam',
            'Employee_idEmployee'
        )->withPivot(['idMember', 'Joined_at', 'Left_at', 'Is_primary']);
    }

    public function projectTeams()
    {
        return $this->hasMany(ProjectTeam::class, 'Team_idTeam', 'idTeam');
    }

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
