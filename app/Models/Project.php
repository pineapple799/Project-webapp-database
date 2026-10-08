<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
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
        'type_Project',
        'Status',
        'Description',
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
            if (! empty($project->idProject)) {
                return;
            }

            DB::transaction(function () use ($project) {
                $latest = self::withTrashed()
                    ->orderBy('idProject', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'P00001';
                } else {
                    $number = (int) substr($latest->idProject, 1);
                    $newId = 'PJ'.str_pad((string) ($number + 1), 5, '0', STR_PAD_LEFT);
                }

                $project->idProject = $newId;
            });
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
    return $this->hasMany(
        ProjectTeam::class,
        'Project_idProject',
        'idProject'
    );
}

public function tasks()
{
    return $this->hasMany(
        Task::class,
        'idProject',
        'idProject'
    );
}
}
