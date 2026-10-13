<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class TaskAssignment extends Model
{
    use SoftDeletes;

    protected $table = 'TaskAssignment';
    protected $primaryKey = 'idTaskAssignmentcol';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'idTaskAssignmentcol',
        'idTask',
        'idMember',
        'AssignedByidEmployee',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($taskAssignment) {
            if (!empty($taskAssignment->idTaskAssignmentcol)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idTaskAssignmentcol', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idTaskAssignmentcol, 2) : 0;
            $taskAssignment->idTaskAssignmentcol = 'TA' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'idTask', 'idTask');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'idMember', 'idMember');
    }
}
