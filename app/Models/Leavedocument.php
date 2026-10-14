<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveDocument extends Model
{
    use SoftDeletes;

    protected $table = 'LeaveDocument';
    protected $primaryKey = 'idLeaveDocument';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'idLeaveDocument',
        'file_name',
        'file_path',
        'LeaveRequest_idLeaveRequest',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($doc) {
            if (!empty($doc->idLeaveDocument)) {
                return;
            }

            DB::transaction(function () use ($doc) {
                $latest = self::orderBy('idLeaveDocument', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (!$latest) {
                    $newId = 'LD0001';
                } else {
                    $number = (int) substr($latest->idLeaveDocument, 2);
                    $newId = 'LD' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }

                $doc->idLeaveDocument = $newId;
            });
        });
    }

    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
    public function documents()
    {
        return $this->hasMany(LeaveDocument::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}
