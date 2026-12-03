<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\CatalogosSeeder;
use Database\Seeders\DatosDemoSeeder;
use Database\Seeders\RolesPermisosSeeder;
use Database\Seeders\UsuariosSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Carga roles, catálogos, usuarios y datos de demostración. */
    protected function sembrar(bool $demo = true): void
    {
        $this->seed([RolesPermisosSeeder::class, CatalogosSeeder::class, UsuariosSeeder::class]);
        if ($demo) {
            $this->seed(DatosDemoSeeder::class);
        }
    }

    protected function usuario(string $rol): User
    {
        return User::role($rol)->firstOrFail();
    }
}
