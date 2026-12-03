<?php

namespace App\Policies;

use App\Models\AtencionServicio;
use App\Models\User;

class AtencionServicioPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ver servicios realizados');
    }

    public function view(User $user, AtencionServicio $atencionServicio): bool
    {
        return $user->hasPermissionTo('ver servicios realizados');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('crear servicios realizados');
    }

    public function update(User $user, AtencionServicio $atencionServicio): bool
    {
        return $user->hasPermissionTo('editar servicios realizados');
    }

    public function delete(User $user, AtencionServicio $atencionServicio): bool
    {
        return $user->hasPermissionTo('eliminar servicios realizados');
    }
}
