<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'Role';

    protected $primaryKey = 'idRole';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'idRole',
        'role_name',
    ];

    public function employees()
    {
        return $this->hasMany(
            Employee::class,
            'idRole',
            'idRole'
        );
    }
}
