<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'Team';

    protected $primaryKey = 'idTeam';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'idTeam',
        'TeamName',
    ];

    public function employees()
    {
        return $this->hasMany(
            Employee::class,
            'idTeam',
            'idTeam'
        );
    }
}
