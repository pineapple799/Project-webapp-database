<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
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
                    $newId = 'TM'.str_pad((string) ($number + 1), 4, '0', STR_PAD_LEFT);
                }

                $team->idTeam = $newId;
            });
        });
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {

        return $this->belongsTo(Department::class, 'Department_idDepartment', 'idDepartment');
    }

    /**
     * @return BelongsTo<Employee, $this>
     */
    public function leader(): BelongsTo
    {

        return $this->belongsTo(Employee::class, 'Employee_idLeader', 'idEmployee');
    }

    /**
     * @return HasMany<Member, $this>
     */
    public function members(): HasMany
    {

        return $this->hasMany(Member::class, 'Team_idTeam', 'idTeam');
    }

    /**
     * @return BelongsToMany<Employee, $this, Pivot, 'pivot'>
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            Employee::class,
            'Member',
            'Team_idTeam',
            'Employee_idEmployee'
        )->withPivot(['idMember', 'Joined_at', 'Left_at', 'Is_primary']);
    }

    /**
     * @return HasMany<ProjectTeam, $this>
     */
    public function projectTeams(): HasMany
    {

        return $this->hasMany(ProjectTeam::class, 'Team_idTeam', 'idTeam');
    }

    /**
     * @return BelongsToMany<Project, $this, Pivot, 'pivot'>
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'ProjectTeam',
            'Team_idTeam',
            'Project_idProject'
        )->withPivot(['idProjectTeam', 'Responsibility_type', 'Start_date', 'End_date']);
    }
}
