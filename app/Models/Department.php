<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Department extends Model
{
    protected $table = 'Department';

    protected $primaryKey = 'idDepartment';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'idDepartment',
        'DepartmentName',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($department) {
            if (! empty($department->idDepartment)) {
                return;
            }

            DB::transaction(function () use ($department) {
                $latest = self::orderBy('idDepartment', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'DEP001';
                } else {
                    $number = (int) substr($latest->idDepartment, 3);
                    $newId = 'DEP'.str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
                }

                $department->idDepartment = $newId;
            });
        });
    }

    /**
     * @return HasMany<Employee, $this>
     */
    public function employees(): HasMany
    {

        return $this->hasMany(Employee::class, 'Primary_Department_id', 'idDepartment');
    }

    /**
     * @return HasMany<Team, $this>
     */
    public function teams(): HasMany
    {

        return $this->hasMany(Team::class, 'Department_idDepartment', 'idDepartment');
    }
}
