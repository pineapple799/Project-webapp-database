<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveRequest extends Model
{
    use SoftDeletes;

    protected $table = 'LeaveRequest';
    protected $primaryKey = 'idLeaveRequest';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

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
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'hr_received_at' => 'datetime',
        ];
    }

    // พนักงานผู้ยื่นคำขอลา
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idEmployee', 'idEmployee');
    }

    // ประเภทการลา
    public function typeLeave()
    {
        return $this->belongsTo(TypeLeave::class, 'type_Leave_idtype_Leave', 'idtype_Leave');
    }

    // ฝ่าย HR ผู้รับเรื่อง
    public function hrReceiver()
    {
        return $this->belongsTo(Employee::class, 'hr_received_by', 'idEmployee');
    }

    // ประวัติการอนุมัติของคำขอนี้
    public function approvals()
    {
        return $this->hasMany(Approval::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }

    // เอกสารแนบประกอบการลา
    public function documents()
    {
        return $this->hasMany(LeaveDocument::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}