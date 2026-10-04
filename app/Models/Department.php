<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;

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

            DB::transaction(function () use ($department) {
                $latest = self::orderBy('idDepartment', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (!$latest) {
                    $newId = 'DEP001';
                } else {
                    $number = (int) substr($latest->idDepartment, 3);
                    $newId = 'DEP' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
                }

                $department->idDepartment = $newId;
            });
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
