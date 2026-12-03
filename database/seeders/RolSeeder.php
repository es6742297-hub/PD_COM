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
        $admin = Role::create(['name' => 'Administrador']);
        $editor = Role::create(['name' => 'Editor']);
        $lector = Role::create(['name' => 'Lector']);
        $podologo = Role::create(['name' => 'Podologo']);

        // Podologo (podologos = Users con este rol): Admin = CRUD, Editor = Update, Lector = Read
        Permission::create(['name' => 'crear podologos'])->syncRoles([$admin]);
        Permission::create(['name' => 'editar podologos'])->syncRoles([$admin, $editor]);
        Permission::create(['name' => 'eliminar podologos'])->syncRoles([$admin]);
        Permission::create(['name' => 'ver podologos'])->syncRoles([$admin, $editor, $lector]);

        // Servicios: Admin = CRUD, Editor = Read, Lector = Read
        Permission::create(['name' => 'crear servicios'])->syncRoles([$admin]);
        Permission::create(['name' => 'editar servicios'])->syncRoles([$admin]);
        Permission::create(['name' => 'eliminar servicios'])->syncRoles([$admin]);
        Permission::create(['name' => 'ver servicios'])->syncRoles([$admin, $editor, $lector]);

        // Atenciones: Admin = CRUD, Editor = Update, Lector = Read
        Permission::create(['name' => 'crear atenciones'])->syncRoles([$admin]);
        Permission::create(['name' => 'editar atenciones'])->syncRoles([$admin, $editor]);
        Permission::create(['name' => 'eliminar atenciones'])->syncRoles([$admin]);
        Permission::create(['name' => 'ver atenciones'])->syncRoles([$admin, $editor, $lector]);
        Permission::create(['name' => 'restaurar atenciones'])->syncRoles([$admin]);
        Permission::create(['name' => 'forzar eliminar atenciones'])->syncRoles([$admin]);

        // Servicios realizados (AtencionServicio): Podologo = Create, Admin = Update+Delete, Editor = Update
        Permission::create(['name' => 'crear servicios realizados'])->syncRoles([$podologo]);
        Permission::create(['name' => 'editar servicios realizados'])->syncRoles([$admin, $editor]);
        Permission::create(['name' => 'eliminar servicios realizados'])->syncRoles([$admin]);
        Permission::create(['name' => 'ver servicios realizados'])->syncRoles([$admin, $editor, $podologo]);

        // Nomina Semanal: Solo Admin = CRUD
        Permission::create(['name' => 'crear nomina'])->syncRoles([$admin]);
        Permission::create(['name' => 'editar nomina'])->syncRoles([$admin]);
        Permission::create(['name' => 'eliminar nomina'])->syncRoles([$admin]);
        Permission::create(['name' => 'ver nomina'])->syncRoles([$admin]);
    }
}
