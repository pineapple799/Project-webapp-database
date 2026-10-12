<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'Project';

    protected $primaryKey = 'idProject';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'idProject',
        'Project_name',
        'type_Project',
        'Process',
        'Description',
    ];
}