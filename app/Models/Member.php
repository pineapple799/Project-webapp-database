<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Member extends Model
{
    protected $table = 'Member';
    protected $primaryKey = 'idMember';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idMember',
        'Employee_idEmployee',
        'Team_idTeam',
        'Joined_at',
        'Left_at',
        'Is_primary',
    ];

    protected function casts(): array
    {
        return [
            'Joined_at' => 'date',
            'Left_at' => 'date',
            'Is_primary' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (!empty($member->idMember)) {
                return;
            }

            DB::transaction(function () use ($member) {
                $latest = self::orderBy('idMember', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (!$latest) {
                    $newId = 'MEM001';
                } else {
                    $number = (int) substr($latest->idMember, 3);
                    $newId = 'MEM' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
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
}
