<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskSubmittion extends Model

{
    protected $table = 'taskSubmittion';
    
    protected $fillable = [
        'task_id',
        'user_id',
        'submission',
        'file',
        'file_url',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

public function task()
{
    return $this->belongsTo(Task::class, 'task_id', 'idTask');
}

public function user()
{
    return $this->belongsTo(Employee::class, 'user_id', 'idEmployee');
}
}