<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use SoftDeletes;

    protected $table = 'Attendance';
    protected $primaryKey = 'idAttendance';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';
    const DELETED_AT = 'deleteAt';

    protected $fillable = [
        'idAttendance',
        'idEmployee',
        'Date',
        'check_in',
        'check_out',
    ];

    protected function casts(): array
    {
        return [
            'Date' => 'date',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idEmployee', 'idEmployee');
    }
}