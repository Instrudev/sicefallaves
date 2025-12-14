<?php

namespace Modules\SC\Database\Seeders;


use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class SCDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();

       // $this->call(AppTableSeeder::class);
       // $this->call(PeopleTableSeeder::class);
        $this->call(PermissionsTableSeeder::class);
        //$this->call(RolesTableSeeder::class);
        //$this->call(UsersTableSeeder::class);
        DB::commit();
    }
}
