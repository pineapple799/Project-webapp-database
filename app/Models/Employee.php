<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable;
    
    protected $table = 'employees';
    protected $primaryKey = 'idEmployee';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idEmployee',
        'employee_Fname',
        'employee_Lname',
        'phone',
        'email',
        'password',
        'gender',
        'address',
        'card_id',
        'idRole',
        'idTeam',
        'manager_idEmployee',
    ];
protected static function boot()
{
    parent::boot();

    static::creating(function ($employee) {
        DB::transaction(function () use ($employee) {
            $latest = self::orderBy('idEmployee', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$latest) {
                $newId = 'EMP001';
            } else {
                $number = (int) substr($latest->idEmployee, 3);
                $newNumber = $number + 1;
                $newId = 'EMP' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            }

            $employee->idEmployee = $newId;
        });
    });
}
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function manager()
    {
        return $this->belongsTo(
            Employee::class,
            'manager_idEmployee',
            'idEmployee'
        );
    }

    public function subordinates()
    {
        return $this->hasMany(
            Employee::class,
            'manager_idEmployee',
            'idEmployee'
        );
    }

    public function role()
    {
        return $this->belongsTo(
            Role::class,
            'idRole',
            'idRole'
        );
    }

    public function team()
    {
        return $this->belongsTo(
            Team::class,
            'idTeam',
            'idTeam'
        );
    }
}