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

    protected $table = 'Task';
    protected $primaryKey = 'idTask';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'idTask',
        'Task_name',
        'Status',
        'Weight',
        'Description',
        'idProject',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    protected static function boot()
    {
        return $this->belongsTo(
            Project::class,
            'idProject',
            'idProject'
        );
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
