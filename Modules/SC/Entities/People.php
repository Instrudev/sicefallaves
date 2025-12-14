<?php
namespace Modules\SC\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable;

class People extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable, SoftDeletes, HasFactory;

    // Sé explícito con el nombre de la tabla
    protected $table = 'people';

    protected $fillable = [
        'document_type',
        'document_number',
        'date_of_issue',
        'first_name',
        'first_last_name',
        'second_last_name',
        'date_of_birth',
        'blood_type',
        'gender',
        'eps_id',
        'marital_status',
        'military_card',
        'socioeconomical_status',
        'sisben_level',
        'address',
        'telephone1',
        'telephone2',
        'telephone3',
        'personal_email',
        'misena_email',
        'sena_email',
        'avatar',
        'biometric_code',
        'population_group_id',
        'pension_entity_id'
    ];

    // Casts útiles (ajusta según tus columnas reales)
    protected $casts = [
        'date_of_issue' => 'date',
        'date_of_birth' => 'date',
    ];

    protected static function newFactory()
    {
        return \Modules\SC\Database\factories\PeopleFactory::new();
    }
}
