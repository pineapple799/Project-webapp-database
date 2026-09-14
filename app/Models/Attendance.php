<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attendance) {
            if (! empty($attendance->idAttendance)) {
                return;
            }

            DB::transaction(function () use ($attendance) {
                $latest = self::withTrashed()
                    ->orderBy('idAttendance', 'desc')
                    ->lockForUpdate()
                    ->first();

                if (! $latest) {
                    $newId = 'ATT001';
                } else {
                    $number = (int) substr($latest->idAttendance, 3);
                    $newId = 'ATT'.str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
                }

                $attendance->idAttendance = $newId;
            });
        });
    }

    /**
     * @return BelongsTo<Employee, $this>
     */
    public function employee(): BelongsTo
    {

        return $this->belongsTo(Employee::class, 'idEmployee', 'idEmployee');
    }
}
