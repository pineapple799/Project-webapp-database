<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\HasMany;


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
            if (! empty($role->idRole)) {
                return;
            }

            DB::transaction(function () use ($role) {
                $latest = self::withTrashed()
                    ->orderBy('idRole', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'R001';
                } else {
                    $number = (int) substr($latest->idRole, 1);
                    $newId = 'R'.str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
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
