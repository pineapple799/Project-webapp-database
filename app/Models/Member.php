<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Member extends Model
{
    use SoftDeletes;

    protected $table = 'Member';
    protected $primaryKey = 'idMember';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idMember',
        'Employee_idEmployee',
        'Team_idTeam',
        'Joined_at',
        'Left_at',
        'Is_primary',
    ];

    protected $casts = [
        'Joined_at' => 'date',
        'Left_at' => 'date',
        'Is_primary' => 'boolean',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (! empty($member->idMember)) {
                return;
            }

            DB::transaction(function () use ($member) {
                $latest = self::orderBy('idMember', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'MEM001';
                } else {
                    $number = (int) substr($latest->idMember, 3);
                    $newId = 'MEM'.str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
                }

                $member->idMember = $newId;
            });
        });
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'Team_idTeam', 'idTeam');
    }

    public function taskAssignments()
    {
        return $this->hasMany(TaskAssignment::class, 'idMember', 'idMember');
    }
}
