<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class ProjectTeam extends Model
{
    use SoftDeletes;

    protected $table = 'ProjectTeam';
    protected $primaryKey = 'idProjectTeam';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idProjectTeam',
        'Project_idProject',
        'Team_idTeam',
        'Responsibility_type',
        'Start_date',
        'End_date',
    ];

    protected $casts = [
        'Start_date' => 'date',
        'End_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($projectTeam) {
            if (!empty($projectTeam->idProjectTeam)) {
                return;
            }

            $latest = self::withTrashed()
                ->orderBy('idProjectTeam', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idProjectTeam, 2) : 0;
            $projectTeam->idProjectTeam = 'PT' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);

        });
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
