<?php

namespace Modules\SIGAC\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Key extends Model
{
    use HasFactory;

    public const STATUS_AVAILABLE = 'AVAILABLE';
    public const STATUS_IN_USE = 'IN_USE';

    protected $fillable = [
        'status',
    ];

    public function environmentKeys()
    {
        return $this->hasMany(EnvironmentKey::class);
    }

    public function wheelSlot()
    {
        return $this->hasOne(WheelSlot::class, 'current_key_id');
    }

    public function movements()
    {
        return $this->hasMany(KeyMovement::class);
    }
}
