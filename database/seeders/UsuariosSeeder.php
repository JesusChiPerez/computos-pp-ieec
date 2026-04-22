<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador del sistema
        $admin = User::firstOrCreate(
            ['email' => 'admin@ieec.mx'],
            [
                'name'     => 'Administrador IEEC',
                'password' => Hash::make('Admin2026$'),
            ]
        );
        $admin->assignRole('administrador');

        // Presidencia CCE
        $presidencia = User::firstOrCreate(
            ['email' => 'presidencia@ieec.mx'],
            [
                'name'     => 'Presidencia CCE',
                'password' => Hash::make('Presidencia2026$'),
            ]
        );
        $presidencia->assignRole('presidencia_cce');

        // Secretaría CCE
        $secretaria = User::firstOrCreate(
            ['email' => 'secretaria@ieec.mx'],
            [
                'name'     => 'Secretaría CCE',
                'password' => Hash::make('Secretaria2026$'),
            ]
        );
        $secretaria->assignRole('secretaria_cce');

        // Usuarios de prueba por rol
        $consejeria = User::firstOrCreate(
            ['email' => 'consejeria.gt1@ieec.mx'],
            [
                'name'     => 'Consejería GT-1',
                'password' => Hash::make('Consejeria2026$'),
            ]
        );
        $consejeria->assignRole('consejeria_gt');

        $auxCaptura = User::firstOrCreate(
            ['email' => 'captura.gt1@ieec.mx'],
            [
                'name'     => 'Auxiliar Captura GT-1',
                'password' => Hash::make('Captura2026$'),
            ]
        );
        $auxCaptura->assignRole('auxiliar_captura');

        $auxBodega = User::firstOrCreate(
            ['email' => 'bodega@ieec.mx'],
            [
                'name'     => 'Auxiliar Bodega',
                'password' => Hash::make('Bodega2026$'),
            ]
        );
        $auxBodega->assignRole('auxiliar_bodega');

        $observador = User::firstOrCreate(
            ['email' => 'observador@ieec.mx'],
            [
                'name'     => 'Observador',
                'password' => Hash::make('Observador2026$'),
            ]
        );
        $observador->assignRole('observador');
    }
}