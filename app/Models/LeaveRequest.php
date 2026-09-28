<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class LeaveRequest extends Model
{
    use SoftDeletes;

    protected $table = 'LeaveRequest';
    protected $primaryKey = 'idLeaveRequest';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idLeaveRequest',
        'start_date',
        'end_date',
        'reason',
        'Status',
        'idEmployee',
        'type_Leave_idtype_Leave',
        'hr_received_by',
        'hr_received_at',
        'Reject_reason',
        'Approval',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'hr_received_at' => 'datetime',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($leaveRequest) {
            if (! empty($leaveRequest->idLeaveRequest)) {
                return;
            }

            DB::transaction(function () use ($leaveRequest) {
                $latest = self::withTrashed()
                    ->orderBy('idLeaveRequest', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'LR0001';
                } else {
                    $number = (int) substr($latest->idLeaveRequest, 2);
                    $newId = 'LR'.str_pad((string) ($number + 1), 4, '0', STR_PAD_LEFT);
                }

                $leaveRequest->idLeaveRequest = $newId;
            });
        });
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idEmployee', 'idEmployee');
    }

    public function typeLeave()
    {
        return $this->belongsTo(TypeLeave::class, 'type_Leave_idtype_Leave', 'idtype_Leave');
    }

    public function receivedBy()
    {
        return $this->belongsTo(Employee::class, 'hr_received_by', 'idEmployee');
    }

    public function documents()
    {
        return $this->hasMany(LeaveDocument::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}
