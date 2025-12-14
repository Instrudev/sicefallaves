<?php

namespace Modules\SIGAC\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\SICA\Entities\Environment;

class EnvironmentKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'environment_id',
        'key_id',
    ];

    public function environment()
    {
        return $this->belongsTo(Environment::class);
    }

    public function key()
    {
        return $this->belongsTo(Key::class);
    }
}
