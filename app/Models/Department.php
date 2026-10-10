<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Department extends Model
{
    use SoftDeletes;

    protected $table = 'Department';
    protected $primaryKey = 'idDepartment';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'idDepartment',
        'DepartmentName',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($department) {
            if (!empty($department->idDepartment)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idDepartment', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idDepartment, 1) : 0;
            $department->idDepartment = 'D' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
        });
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'Primary_Department_id', 'idDepartment');
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'Department_idDepartment', 'idDepartment');
    }
}
