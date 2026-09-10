<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'Task_idTask', 'idTask');
    }
}