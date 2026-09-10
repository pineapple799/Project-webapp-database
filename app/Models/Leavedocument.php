<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveDocument extends Model
{
    protected $table = 'LeaveDocument';
    protected $primaryKey = 'idLeaveDocument';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idLeaveDocument',
        'file_name',
        'file_path',
        'uploaded_at',
        'LeaveRequest_idLeaveRequest',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}