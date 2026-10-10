<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
            if (! empty($projectTeam->idProjectTeam)) {
                return;
            }

            DB::transaction(function () use ($projectTeam) {
                // Legacy IDs have inconsistent padding (for example PT006 and PT0007),
                // so compare their numeric suffixes instead of sorting the strings.
                $highestNumber = self::withTrashed()
                    ->pluck('idProjectTeam')
                    ->map(function ($id): int {
                        return preg_match('/(\d+)$/', (string) $id, $matches)
                            ? (int) $matches[1]
                            : 0;
                    })
                    ->max() ?? 0;

                $newId = 'PT'.str_pad((string) ($highestNumber + 1), 4, '0', STR_PAD_LEFT);

                $projectTeam->idProjectTeam = $newId;
            });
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
