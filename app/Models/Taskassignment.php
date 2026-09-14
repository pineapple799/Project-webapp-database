<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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
                    $newId = 'TA'.str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }

                $taskAssignment->idTaskAssignment = $newId;
            });
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'Task_idTask', 'idTask');
    }
}
