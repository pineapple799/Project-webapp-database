<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($approval) {
            if (! empty($approval->idApproval)) {
                return;
            }

            DB::transaction(function () use ($approval) {
                $latest = self::orderBy('idApproval', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'AP0001';
                } else {
                    $number = (int) substr($latest->idApproval, 2);
                    $newId = 'AP'.str_pad((string) ($number + 1), 4, '0', STR_PAD_LEFT);
                }

                $approval->idApproval = $newId;
            });
        });
    }

    // พนักงานผู้อนุมัติ/พิจารณา
    /**
     * @return BelongsTo<Employee, $this>
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    // คำขอลาที่ถูกอนุมัติ/พิจารณา
    /**
     * @return BelongsTo<LeaveRequest, $this>
     */
    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}
