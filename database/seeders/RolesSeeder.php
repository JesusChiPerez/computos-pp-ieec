<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permisos = [
            // Administración
            'gestionar_usuarios',
            'gestionar_municipios',
            'gestionar_grupos_trabajo',
            'ver_audit_logs',
            'configurar_sistema',

            // Sesión CCE
            'abrir_sesion_computo',
            'cerrar_sesion_computo',

            // Recepción
            'registrar_recepcion_paquetes',
            'ver_recepcion_paquetes',

            // Bodega
            'registrar_movimientos_bodega',
            'ver_movimientos_bodega',

            // Escrutinio GT
            'capturar_actas_mrv',
            'registrar_recuento',
            'cerrar_acta_circunstanciada',
            'ver_escrutinio',

            // Cómputo municipal
            'ver_computo_municipal',
            'verificar_computo_municipal',
            'generar_constancia',
            'registrar_remision',

            // General
            'ver_dashboard',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Crear roles y asignar permisos
        $administrador = Role::firstOrCreate(['name' => 'administrador']);
        $administrador->givePermissionTo(Permission::all());

        $presidencia = Role::firstOrCreate(['name' => 'presidencia_cce']);
        $presidencia->givePermissionTo([
            'ver_dashboard',
            'abrir_sesion_computo',
            'cerrar_sesion_computo',
            'ver_recepcion_paquetes',
            'ver_movimientos_bodega',
            'ver_escrutinio',
            'ver_computo_municipal',
            'verificar_computo_municipal',
            'generar_constancia',
            'registrar_remision',
        ]);

        $secretaria = Role::firstOrCreate(['name' => 'secretaria_cce']);
        $secretaria->givePermissionTo([
            'ver_dashboard',
            'ver_recepcion_paquetes',
            'ver_movimientos_bodega',
            'ver_escrutinio',
            'ver_computo_municipal',
            'verificar_computo_municipal',
            'generar_constancia',
            'registrar_remision',
        ]);

        $consejeria = Role::firstOrCreate(['name' => 'consejeria_gt']);
        $consejeria->givePermissionTo([
            'ver_dashboard',
            'ver_recepcion_paquetes',
            'registrar_recepcion_paquetes',
            'ver_movimientos_bodega',
            'ver_escrutinio',
            'registrar_recuento',
            'cerrar_acta_circunstanciada',
        ]);

        $auxCaptura = Role::firstOrCreate(['name' => 'auxiliar_captura']);
        $auxCaptura->givePermissionTo([
            'ver_dashboard',
            'ver_recepcion_paquetes',
            'registrar_recepcion_paquetes',
            'capturar_actas_mrv',
            'ver_escrutinio',
        ]);

        $auxBodega = Role::firstOrCreate(['name' => 'auxiliar_bodega']);
        $auxBodega->givePermissionTo([
            'ver_dashboard',
            'registrar_movimientos_bodega',
            'ver_movimientos_bodega',
        ]);

        $observador = Role::firstOrCreate(['name' => 'observador']);
        $observador->givePermissionTo([
            'ver_dashboard',
            'ver_recepcion_paquetes',
            'ver_movimientos_bodega',
            'ver_escrutinio',
            'ver_computo_municipal',
        ]);
    }
}