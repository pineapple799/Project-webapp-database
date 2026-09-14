<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Task extends Model
{
    use SoftDeletes;

    protected $table = 'Task';

    protected $primaryKey = 'idTask';

    public $incrementing = false;

    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';

    const UPDATED_AT = 'updatedAt';

    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idTask',
        'NameTask',
        'Status',
        'idProject',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($task) {
            if (! empty($task->idTask)) {
                return;
            }

            DB::transaction(function () use ($task) {
                $latest = self::withTrashed()
                    ->orderBy('idTask', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'TSK001';
                } else {
                    $number = (int) substr($latest->idTask, 3);
                    $newId = 'TSK'.str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
                }

                $task->idTask = $newId;
            });
        });
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {

        return $this->belongsTo(Project::class, 'idProject', 'idProject');
    }

    /**
     * @return HasMany<TaskAssignment, $this>
     */
    public function assignments(): HasMany
    {

        return $this->hasMany(TaskAssignment::class, 'Task_idTask', 'idTask');
    }

    /**
     * @return BelongsToMany<Employee, $this, Pivot, 'pivot'>
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            Employee::class,
            'TaskAssignment',
            'Task_idTask',
            'Employee_idEmployee'
        )->withPivot(['idTaskAssignment']);
    }
}
