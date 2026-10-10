<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class TypeLeave extends Model
{
    use SoftDeletes;

    protected $table = 'type_Leave';
    protected $primaryKey = 'idtype_Leave';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idtype_Leave',
        'Type_Leave_Name',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($typeLeave) {
            if (!empty($typeLeave->idtype_Leave)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idtype_Leave', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idtype_Leave, 1) : 0;
            $typeLeave->idtype_Leave = 'L' . str_pad($number + 1, 2, '0', STR_PAD_LEFT);
        });
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'type_Leave_idtype_Leave', 'idtype_Leave');
    }
}
