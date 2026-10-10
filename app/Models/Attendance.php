<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Attendance extends Model
{
    use SoftDeletes;

    protected $table = 'Attendance';
    protected $primaryKey = 'idAttendance';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idAttendance',
        'idEmployee',
        'Date',
        'check_in',
        'check_out',
    ];

    protected $casts = [
        'Date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attendance) {
            if (!empty($attendance->idAttendance)) {
                return;
            }

            $latest = self::withTrashed()
                ->where('idAttendance', 'like', 'AD%')
                ->orderBy('idAttendance', 'desc')
                ->lockForUpdate()
                ->first();

            $number = $latest ? (int) substr($latest->idAttendance, 2) : 0;
            $attendance->idAttendance = 'AD' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idEmployee', 'idEmployee');
    }
}
