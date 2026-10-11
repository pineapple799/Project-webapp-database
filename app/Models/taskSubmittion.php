<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskSubmittion extends Model
{
    protected $table = 'TaskSubmittion';
    protected $primaryKey = 'idTaskSubmittion';
    public $incrementing = false;
    protected $keyType = 'string';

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
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];
    protected static function booted(): void
    {
        static::creating(function (self $submission) {
            $key = $submission->getKeyName();

            if (!empty($submission->getAttribute($key))) {
                return;
            }

            $lastId = static::query()->where($key, 'like', 'TS%')->orderByRaw("CAST(SUBSTR(idTaskSubmittion, 3) AS INTEGER) DESC")->value($key);
            $nextNumber = $lastId ? (int) substr($lastId, 2) + 1 : 1;

            $submission->setAttribute($key, 'TS' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT)
            );
        });
    
        }

    public function task()
    {
        return $this->belongsTo(Task::class, 'idTaskSubmittion', 'idTask');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idTaskSubmittion', 'idEmployee');
    }
}