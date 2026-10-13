<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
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

    protected static function booted()
    {
        static::creating(function ($member) {
            // สร้างรหัสอัตโนมัติ หากไม่ได้กำหนดหรือรหัสซ้ำ
            $idExists = !empty($member->idMember)
                && DB::table('Member')
                    ->where('idMember', $member->idMember)
                    ->exists();

            if (empty($member->idMember) || $idExists) {
                $maxNumber = DB::table('Member')
                    ->where('idMember', 'like', 'M%')
                    ->selectRaw(
                        'MAX(CAST(SUBSTR(idMember, 2) AS INTEGER)) AS max_number'
                    )
                    ->value('max_number');

                $number = (int) $maxNumber + 1;

                do {
                    $newId = 'M' . str_pad(
                        $number,
                        3,
                        '0',
                        STR_PAD_LEFT
                    );

                    $number++;
                } while (
                    DB::table('Member')
                        ->where('idMember', $newId)
                        ->exists()
                );

                $member->idMember = $newId;
            }
        });
    }

    // ความสัมพันธ์กับ Employee
    public function employee()
    {
        return $this->belongsTo(
            Employee::class,
            'Employee_idEmployee',
            'idEmployee'
        );
    }

    // ความสัมพันธ์กับ Team
    public function team()
    {
        return $this->belongsTo(
            Team::class,
            'Team_idTeam',
            'idTeam'
        );
    }

    // ความสัมพันธ์กับ TaskAssignment
    public function taskAssignments()
    {
        return $this->hasMany(
            TaskAssignment::class,
            'idMember',
            'idMember'
        );
    }
}
