<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($doc) {
            if (! empty($doc->idLeaveDocument)) {
                return;
            }

            DB::transaction(function () use ($doc) {
                $latest = self::orderBy('idLeaveDocument', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'LD0001';
                } else {
                    $number = (int) substr($latest->idLeaveDocument, 2);
                    $newId = 'LD'.str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }

                $doc->idLeaveDocument = $newId;
            });
        });
    }

    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class, 'LeaveRequest_idLeaveRequest', 'idLeaveRequest');
    }
}
