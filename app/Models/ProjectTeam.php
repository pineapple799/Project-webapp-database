<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTeam extends Model
{
    protected $table = 'ProjectTeam';
    protected $primaryKey = 'idProjectTeam';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idProjectTeam',
        'Project_idProject',
        'Team_idTeam',
        'Responsibility_type',
        'Start_date',
        'End_date',
    ];

    protected function casts(): array
    {
        return [
            'Start_date' => 'date',
            'End_date' => 'date',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'Project_idProject', 'idProject');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'Team_idTeam', 'idTeam');
    }
}