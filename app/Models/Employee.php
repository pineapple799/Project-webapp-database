<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'Employee';
    protected $primaryKey = 'idEmployee';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idEmployee',
        'Employee_Fname',
        'Employee_Lname',
        'phone',
        'email',
        'password_hash',
        'idRole',
        'manager_id',
        'Gender',
        'Address',
        'Primary_Department_id',
        'card_id',
        'edit_by',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
        ];
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (! empty($employee->idEmployee)) {
                return;
            }

            DB::transaction(function () use ($employee) {
                $latest = self::withTrashed()
                    ->orderBy('idEmployee', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'EMP001';
                } else {
                    $number = (int) substr($latest->idEmployee, 3);
                    $newId = 'EMP'.str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
                }

                $employee->idEmployee = $newId;
            });
        });
    }
    // Laravel looks for `password` by default; the column here is `password_hash`.
    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'idRole', 'idRole');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'Primary_Department_id', 'idDepartment');
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id', 'idEmployee');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id', 'idEmployee');
    }

    public function leadTeams()
    {
        return $this->hasMany(Team::class, 'Employee_idLeader', 'idEmployee');
    }

    public function memberships()
    {
        return $this->hasMany(Member::class, 'Employee_idEmployee', 'idEmployee');
    }

    // ทีมทั้งหมดที่สังกัด 
    public function teams()
    {
        return $this->belongsToMany(
            Team::class,
            'Member',
            'Employee_idEmployee',
            'Team_idTeam'
        )->withPivot(['idMember', 'Joined_at', 'Left_at', 'Is_primary']);
    }

    // ทีมที่เป็นหัวหน้า
    public function ledTeams()
    {
        return $this->hasMany(Team::class, 'Employee_idLeader', 'idEmployee');
    }

    // คำขอลาที่ยื่นเอง
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'idEmployee', 'idEmployee');
    }

    // งานที่ถูกมอบหมาย 
    public function tasks()
    {
        return $this->belongsToMany(Task::class,'TaskAssignment','Employee_idEmployee','Task_idTask')->withPivot(['idTaskAssignment']);
    }

    // บันทึกเวลาเข้า-ออกงาน

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'idEmployee', 'idEmployee');
    }

    public function taskassignment()
    {
        return $this->hasMany(TaskAssignment::class, 'Employee_idEmployee', 'idEmployee');
    }


    public function receivedLeaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'hr_received_by', 'idEmployee');
    }
}
