<?php

namespace Modules\SIGAC\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\SICA\Entities\Environment;
use OwenIt\Auditing\Contracts\Auditable;

class EnvironmentInstructorProgram extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ['instructor_program_id', 'environment_id', 'angle_deg'];


    protected $dates = ['deleted_at']; // Atributos que deben ser tratados como objetos Carbon

    protected $hidden = [ // Atributos ocultos para no representarlos en las salidas con formato JSON
        'created_at',
        'updated_at'
    ];



    public function environment()
    {
        return $this->belongsTo(related: Environment::class);
    }
    public function instructor_program()
    {
        return $this->belongsTo(InstructorProgram::class);
    }
}
