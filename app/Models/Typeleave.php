<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeLeave extends Model
{
    use SoftDeletes;

    protected $table = 'type_Leave';
    protected $primaryKey = 'idtype_Leave';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idtype_Leave',
        'Type_Leave_Name',
    ];
protected static function boot()
    {
        parent::boot();

        static::creating(function ($type_Leave) {
            if (!empty($type_Leave->idtype_Leave)) {
                return;
            }

            DB::transaction(function () use ($type_Leave) {
                $latest = self::orderBy('idtype_Leave', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (!$latest) {
                    $newId = 'TL01';
                } else {
                    $number = (int) substr($latest->idDepartment, 2);
                    $newNumber = $number + 1;
                    $newId = 'TL' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
                }

                $type_Leave->idtype_Leave = $newId;
            });
        });
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'type_Leave_idtype_Leave', 'idtype_Leave');
    }
}