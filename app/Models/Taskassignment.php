<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class TaskAssignment extends Model
{
    protected $table = 'TaskAssignment';

    protected $primaryKey = 'idTaskAssignment';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'idTaskAssignment',
        'Employee_idEmployee',
        'Task_idTask',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($taskAssignment) {
            if (! empty($taskAssignment->idTaskAssignment)) {
                return;
            }

            DB::transaction(function () use ($taskAssignment) {
                $latest = self::orderBy('idTaskAssignment', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'TA0001';
                } else {
                    $number = (int) substr($latest->idTaskAssignment, 2);
                    $newId = 'TA'.str_pad((string) ($number + 1), 4, '0', STR_PAD_LEFT);
                }

                $taskAssignment->idTaskAssignment = $newId;
            });
        });
    }

    /**
     * @return BelongsTo<Employee, $this>
     */
    public function employee(): BelongsTo
    {

        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {

        return $this->belongsTo(Task::class, 'Task_idTask', 'idTask');
    }
}
