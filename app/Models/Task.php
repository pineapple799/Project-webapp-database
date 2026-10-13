<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Task extends Model
{
    use SoftDeletes;

    protected $table = 'Task';
    protected $primaryKey = 'idTask';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'idTask',
        'NameTask',
        'Status',
        'Weight',
        'idProject',
        'Deadline',
        'Description',
    ];

    protected $casts = [
        'Weight' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($task) {
            if (!empty($task->idTask)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idTask', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idTask, 3) : 0;
            $task->idTask = 'TSK' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);

            if (empty($task->Status)) {
                $task->Status = 'Pending';
            }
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
