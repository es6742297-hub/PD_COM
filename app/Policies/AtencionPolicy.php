<?php

namespace App\Policies;

use App\Models\Atencion;
use App\Models\User;

class AtencionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ver atenciones');
    }

    public function view(User $user, Atencion $atencion): bool
    {
        return $user->hasPermissionTo('ver atenciones');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('crear atenciones');
    }

    public function update(User $user, Atencion $atencion): bool
    {
        return $user->hasPermissionTo('editar atenciones');
    }

    public function delete(User $user, Atencion $atencion): bool
    {
        return $user->hasPermissionTo('eliminar atenciones');
    }

    public function restore(User $user, Atencion $atencion): bool
    {
        return $user->hasPermissionTo('restaurar atenciones');
    }

    public function forceDelete(User $user, Atencion $atencion): bool
    {
        return $user->hasPermissionTo('forzar eliminar atenciones');
    }
}
