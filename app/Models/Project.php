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
                // Legacy IDs use both P001 and PJ00001 formats. Compare numeric
                // suffixes instead of parsing or sorting the full strings.
                $highestNumber = self::withTrashed()
                    ->pluck('idProject')
                    ->map(function ($id): int {
                        return preg_match('/(\d+)$/', (string) $id, $matches)
                            ? (int) $matches[1]
                            : 0;
                    })
                    ->max() ?? 0;

                $newId = 'PJ'.str_pad((string) ($highestNumber + 1), 5, '0', STR_PAD_LEFT);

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
