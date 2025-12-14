<?php

namespace Modules\SC\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SICA\Entities\App;
use Modules\SICA\Entities\Role;
use App\Models\User;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $app = App::where('name','SC')->first();
         // Registrar o actualizar rol de SUPERADMINISTRADOR
        $roladmin = Role::updateOrCreate(['slug' => 'sc.admin'], [
            'name' => 'administrador',
            'description' => 'Rol admin sc',
            'description_english' => 'Role administrator of sc',
            'full_access' => 'No',
            'app_id' => $app->id
        ]);


        $user_admin = User::where('nickname','fmartinez')->first();

        $user_admin->roles()->syncWithoutDetaching([$roladmin->id]);
    }
}
