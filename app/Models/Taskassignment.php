<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taskassignment extends Model
{
    protected $table = 'TaskAssignment';

    protected $primaryKey = 'idTaskAssignment';

    public $incrementing = false;

    protected $keyType = 'string';


    public function task()
    {
        return $this->belongsTo(
            Task::class,
            'Task_idTask',
            'idTask'
        );
    }
}