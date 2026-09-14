<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Employee extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'Employee';

    protected $primaryKey = 'idEmployee';

    public $incrementing = false;

    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';

    const UPDATED_AT = 'updatedAt';

    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idEmployee',
        'Employee_Fname',
        'Employee_Lname',
        'phone',
        'email',
        'password_hash',
        'idRole',
        'manager_id',
        'Primary_Department_id',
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

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // ผู้บังคับบัญชาโดยตรง
    /**
     * @return BelongsTo<Employee, $this>
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id', 'idEmployee');
    }

    // ผู้ใต้บังคับบัญชา
    /**
     * @return HasMany<Employee, $this>
     */
    public function subordinates(): HasMany
    {
        return $this->hasMany(Employee::class, 'manager_id', 'idEmployee');
    }

    // ตำแหน่ง/สิทธิ์
    /**
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'idRole', 'idRole');
    }

    // แผนกหลักที่สังกัด
    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'Primary_Department_id', 'idDepartment');
    }

    // แถวสมาชิกภาพในทีมต่างๆ
    /**
     * @return HasMany<Member, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(Member::class, 'Employee_idEmployee', 'idEmployee');
    }

    // ทีมทั้งหมดที่สังกัด
    /**
     * @return BelongsToMany<Team, $this, Pivot, 'pivot'>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            Team::class,
            'Member',
            'Employee_idEmployee',
            'Team_idTeam'
        )->withPivot(['idMember', 'Joined_at', 'Left_at', 'Is_primary']);
    }

    // ทีมที่เป็นหัวหน้า
    /**
     * @return HasMany<Team, $this>
     */
    public function ledTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'Employee_idLeader', 'idEmployee');
    }

    // คำขอลาที่ยื่นเอง
    /**
     * @return HasMany<LeaveRequest, $this>
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class, 'idEmployee', 'idEmployee');
    }

    // งานที่ถูกมอบหมาย
    /**
     * @return BelongsToMany<Task, $this, Pivot, 'pivot'>
     */
    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'TaskAssignment',
            'Employee_idEmployee',
            'Task_idTask'
        )->withPivot(['idTaskAssignment']);
    }

    // บันทึกเวลาเข้า-ออกงาน
    /**
     * @return HasMany<Attendance, $this>
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'idEmployee', 'idEmployee');
    }
}
