<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Project extends Model
{
    use SoftDeletes;

    protected $table = 'Project';
    protected $primaryKey = 'idProject';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idProject',
        'Project_name',
        'Status',
        'Description',
        'ProjectleaderByEmployee_idEmployee',
        'Deadline',
        'ProjectleaderByEmployee_idEmployee',
    ];

    protected $casts = [
        'Deadline' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (!empty($project->idProject)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idProject', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idProject, 1) : 0;
            $project->idProject = 'P' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);

        });
    }

    public function projectLeader()
    {
        return $this->belongsTo(
            Employee::class,
            'ProjectleaderByEmployee_idEmployee',
            'idEmployee'
        );
    }

    public function responsible()
    {
        return $this->belongsTo(
            Employee::class,
            'ProjectleaderByEmployee_idEmployee',
            'idEmployee'
        );
    }


    public function projectTeams()
    {
        return $this->hasMany(ProjectTeam::class, 'Project_idProject', 'idProject');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'idProject', 'idProject');
    }
}
