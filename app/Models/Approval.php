<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $table = 'Approval';
    protected $primaryKey = 'idApproval';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idApproval',
        'Employee_idEmployee',
        'Decision_at',
        'Comment',
        'LeaveRequest_idLeaveRequest',
        'Status',
    ];

    protected function casts(): array
    {
        return [
            'Decision_at' => 'datetime',
        ];
    }

    // พนักงานผู้อนุมัติ/พิจารณา
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    // คำขอลาที่ถูกอนุมัติ/พิจารณา
    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}