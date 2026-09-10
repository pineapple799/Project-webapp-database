<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $table = 'Project';
    protected $primaryKey = 'idProject';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idProject',
        'Project_name',
        'type_Project',
        'Process',
        'Description',
    ];
    protected static function boot()
{
    parent::boot();

    static::creating(function ($project) {
        DB::transaction(function () use ($project) {
            $latest = self::orderBy('idProject', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$latest) {
                $newId = 'P00001';
            } else {
                $number = (int) substr($latest->idProject, 1);
                $newNumber = $number + 1;
                $newId = 'P' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
            }

            $project->idProject = $newId;
        });
    });
}

    // งานย่อยทั้งหมดในโปรเจกต์
    public function tasks()
    {
        return $this->hasMany(Task::class, 'idProject', 'idProject');
    }

    // การมอบหมายทีมให้กับโปรเจกต์นี้
    public function projectTeams()
    {
        return $this->hasMany(ProjectTeam::class, 'Project_idProject', 'idProject');
    }

    // ทีมทั้งหมดที่รับผิดชอบโปรเจกต์นี้ (many-to-many ผ่าน ProjectTeam)
    public function teams()
    {
        return $this->belongsToMany(
            Team::class,
            'ProjectTeam',
            'Project_idProject',
            'Team_idTeam'
        )->withPivot(['idProjectTeam', 'Responsibility_type', 'Start_date', 'End_date']);
    }
}