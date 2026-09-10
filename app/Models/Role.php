<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;

    protected $table = 'Role';
    protected $primaryKey = 'idRole';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idRole',
        'Role_name',
    ];
protected static function boot()
{
    parent::boot();

    static::creating(function ($role) {
        DB::transaction(function () use ($role) {
            $latest = self::orderBy('idRole', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$latest) {
                $newId = 'R001';
            } else {
                $number = (int) substr($latest->idRole, 1);
                $newNumber = $number + 1;
                $newId = 'R' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            }

            $role->idRole = $newId;
        });
    });
}
    public function employees()
    {
        return $this->hasMany(Employee::class, 'idRole', 'idRole');
    }
}