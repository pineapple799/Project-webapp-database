<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskSubmittion extends Model
{
    use SoftDeletes;

    protected $table = 'TaskSubmittion';
    protected $primaryKey = 'idTaskSubmittion';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idTaskSubmittion',
        'task_id',
        'idEmployee',
        'Description',
        'file_path',
        'URL',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'date',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $submission) {
            $key = $submission->getKeyName();

            if (!empty($submission->getAttribute($key))) {
                return;
            }

            $lastId = static::withTrashed()
                ->where($key, 'like', 'TS%')
                ->orderByRaw("CAST(SUBSTR(idTaskSubmittion, 3) AS INTEGER) DESC")
                ->value($key);

            $nextNumber = $lastId ? (int) substr($lastId, 2) + 1 : 1;

            $submission->setAttribute(
                $key,
                'TS' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT)
            );
        });
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id', 'idTask');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idEmployee', 'idEmployee');
    }
}