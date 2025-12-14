<?php

namespace Modules\SIGAC\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WheelSlot extends Model
{
    use HasFactory;

    public const STATUS_READY = 'READY';
    public const STATUS_BUSY = 'BUSY';

    protected $fillable = [
        'slot_number',
        'angle_deg',
        'status',
        'current_key_id',
    ];

    public function key()
    {
        return $this->belongsTo(Key::class, 'current_key_id');
    }
}
