<?php

namespace Modules\SC\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SICA\Entities\App;


class AppTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        App::updateOrCreate(['name' => 'SC'], [
            'url' => '/sc/index', //ponemos la ruta de nuestro proyecto
            'color' => '#ff5e1f', // color
            'icon' => 'fas fa-puzzle-piece', //icono 
            'description' => 'tutorial crear proyecto laravel integrado en sicefa',
            'description_english' => 'tutorial create to proyect laravel into sicefa'
        ]);
    }
}
