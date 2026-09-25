<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
            if (! empty($typeLeave->idtype_Leave)) {
                return;
            }

            DB::transaction(function () use ($typeLeave) {
                $latest = self::withTrashed()
                    ->orderBy('idtype_Leave', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'L01';
                } else {
                    $number = (int) substr($latest->idtype_Leave, 1);
                    $newId = 'L'.str_pad((string) ($number + 1), 2, '0', STR_PAD_LEFT);
                }

                $typeLeave->idtype_Leave = $newId;
            });
        });
    }


    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'type_Leave_idtype_Leave', 'idtype_Leave');
    }
}
