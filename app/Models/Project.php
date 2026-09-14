<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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

    const CREATED_AT = 'createdAt';

    const UPDATED_AT = 'updatedAt';

    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idProject',
        'Project_name',
        'type_Project',
        'Process',
        'Description',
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
                    $newId = 'P'.str_pad((string) ($number + 1), 5, '0', STR_PAD_LEFT);
                }

                $project->idProject = $newId;
            });
        });
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {

        return $this->hasMany(Task::class, 'idProject', 'idProject');
    }

    /**
     * @return HasMany<ProjectTeam, $this>
     */
    public function projectTeams(): HasMany
    {

        return $this->hasMany(ProjectTeam::class, 'Project_idProject', 'idProject');
    }

    /**
     * @return BelongsToMany<Team, $this, Pivot, 'pivot'>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            Team::class,
            'ProjectTeam',
            'Project_idProject',
            'Team_idTeam'
        )->withPivot(['idProjectTeam', 'Responsibility_type', 'Start_date', 'End_date']);
    }
}
