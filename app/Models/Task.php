<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Facades\DB;

class Task extends Model
{
    use SoftDeletes;

    protected $table = 'Task';
    protected $primaryKey = 'idTask';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idTask',
        'NameTask',
        'Status',
        'Weight',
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

    public function project()
    {
        return $this->belongsTo(Project::class, 'idProject', 'idProject');
    }

    public function taskAssignments()
    {
        return $this->hasMany(TaskAssignment::class, 'idTask', 'idTask');
    }
}
