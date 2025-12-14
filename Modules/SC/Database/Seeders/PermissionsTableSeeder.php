<?php

namespace Modules\SC\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SICA\Entities\App;
use Modules\SICA\Entities\Permission;
use Modules\SICA\Entities\Role;
class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions_admin = []; // Permisos para el Administrador
        $app = App::where('name','SC')->first();
        $permission = Permission::updateOrCreate(['slug' => 'sc.admin.dashboard'], [ // Registro o actualización de permiso
            'name' => 'Panel de control del administrador (Administrador)',
            'description' => 'Panel de control del administrador',
            'description_english' => "Administrator's control panel",
            'app_id' => $app->id
        ]);
 
        $permissions_admin[] = $permission->id;
        $rol_admin = Role::where('slug', 'sc.admin')->first(); // Rol Registro Asistencia
        $rol_admin->permissions()->syncWithoutDetaching($permissions_admin);
    }
}
