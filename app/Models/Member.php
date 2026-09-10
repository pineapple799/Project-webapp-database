<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'Employee_idEmployee', 'idEmployee');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'Team_idTeam', 'idTeam');
    }
}