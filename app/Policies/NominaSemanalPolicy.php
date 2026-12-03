<?php

namespace App\Policies;

use App\Models\NominaSemanal;
use App\Models\User;

class NominaSemanalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ver nomina');
    }

    public function view(User $user, NominaSemanal $nominaSemanal): bool
    {
        return $user->hasPermissionTo('ver nomina');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('crear nomina');
    }

    public function update(User $user, NominaSemanal $nominaSemanal): bool
    {
        return $user->hasPermissionTo('editar nomina');
    }

    public function delete(User $user, NominaSemanal $nominaSemanal): bool
    {
        return $user->hasPermissionTo('eliminar nomina');
    }
}
