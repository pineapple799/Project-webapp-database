<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'Task';

    protected $primaryKey = 'idTask';

    public $incrementing = false;

    protected $keyType = 'string';


    public function project()
    {
        return $this->belongsTo(
            Project::class,
            'idProject',
            'idProject'
        );
    }
}