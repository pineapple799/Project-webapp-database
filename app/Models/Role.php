<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Role extends Model
{
    use SoftDeletes;

    protected $table = 'Role';
    protected $primaryKey = 'idRole';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idRole',
        'Role_name',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($role) {
            if (!empty($role->idRole)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idRole', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idRole, 1) : 0;
            $role->idRole = 'R' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
        });
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'idRole', 'idRole');
    }
}
