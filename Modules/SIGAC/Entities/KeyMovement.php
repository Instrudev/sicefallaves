<?php

namespace Modules\SIGAC\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\SICA\Entities\Environment;
use Modules\SICA\Entities\Person;

class KeyMovement extends Model
{
    use HasFactory;

    public const ACTION_DISPENSE = 'DISPENSE';
    public const ACTION_RETURN = 'RETURN';

    protected $fillable = [
        'key_id',
        'person_id',
        'instructor_program_id',
        'environment_id',
        'wheel_slot_id',
        'action',
    ];

    public function key()
    {
        return $this->belongsTo(Key::class);
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function instructorProgram()
    {
        return $this->belongsTo(InstructorProgram::class);
    }

    public function environment()
    {
        return $this->belongsTo(Environment::class);
    }

    public function wheelSlot()
    {
        return $this->belongsTo(WheelSlot::class);
    }
}
