<?php

namespace Modules\SC\Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SICA\Entities\Person;
class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Registrar o actualizar usuario para María Antonia Gonzáles Gonzáles
        $person = Person::where('document_number', 1077872901)->first(); // Consultar Persona
        User::updateOrCreate(['nickname' => 'fmartinez'], [ // Actualizar o crear usuario
            'person_id' => $person->id,
            'email' => 'felipe55065@hotmail.com',
        ]);

    }
}
