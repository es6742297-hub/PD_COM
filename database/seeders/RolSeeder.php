<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'Administrador']);
        $editor = Role::firstOrCreate(['name' => 'Editor']);
        $lector = Role::firstOrCreate(['name' => 'Lector']);
        $podologo = Role::firstOrCreate(['name' => 'Podologo']);

        // Podologo (podologos = Users con este rol): Admin = CRUD, Editor = Update, Lector = Read
        Permission::firstOrCreate(['name' => 'crear podologos'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'editar podologos'])->syncRoles([$admin, $editor]);
        Permission::firstOrCreate(['name' => 'eliminar podologos'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'ver podologos'])->syncRoles([$admin, $editor, $lector]);

        // Servicios: Admin = CRUD, Editor = Read, Lector = Read
        Permission::firstOrCreate(['name' => 'crear servicios'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'editar servicios'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'eliminar servicios'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'ver servicios'])->syncRoles([$admin, $editor, $lector]);

        // Atenciones: Admin = CRUD, Editor = Update, Lector = Read
        Permission::firstOrCreate(['name' => 'crear atenciones'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'editar atenciones'])->syncRoles([$admin, $editor]);
        Permission::firstOrCreate(['name' => 'eliminar atenciones'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'ver atenciones'])->syncRoles([$admin, $editor, $lector]);
        Permission::firstOrCreate(['name' => 'restaurar atenciones'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'forzar eliminar atenciones'])->syncRoles([$admin]);

        // Servicios realizados (AtencionServicio): Podologo = Create, Admin = Update+Delete, Editor = Update
        Permission::firstOrCreate(['name' => 'crear servicios realizados'])->syncRoles([$podologo]);
        Permission::firstOrCreate(['name' => 'editar servicios realizados'])->syncRoles([$admin, $editor]);
        Permission::firstOrCreate(['name' => 'eliminar servicios realizados'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'ver servicios realizados'])->syncRoles([$admin, $editor, $podologo]);

        // Nomina Semanal: Solo Admin = CRUD
        Permission::firstOrCreate(['name' => 'crear nomina'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'editar nomina'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'eliminar nomina'])->syncRoles([$admin]);
        Permission::firstOrCreate(['name' => 'ver nomina'])->syncRoles([$admin]);
    }
}
