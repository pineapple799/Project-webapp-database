<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $table = 'Task';
    protected $primaryKey = 'idTask';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idTask',
        'NameTask',
        'Status',
        'idProject',
    ];

    // โปรเจกต์ที่งานนี้สังกัดอยู่
    public function project()
    {
        return $this->belongsTo(Project::class, 'idProject', 'idProject');
    }

    // การมอบหมายงานให้พนักงาน
    public function assignments()
    {
        return $this->hasMany(TaskAssignment::class, 'Task_idTask', 'idTask');
    }

    // พนักงานทั้งหมดที่ถูกมอบหมายงานนี้ (many-to-many ผ่าน TaskAssignment)
    public function employees()
    {
        return $this->belongsToMany(
            Employee::class,
            'TaskAssignment',
            'Task_idTask',
            'Employee_idEmployee'
        )->withPivot(['idTaskAssignment']);
    }
}