<?php

namespace App\Policies;

use App\Models\Podologo;
use App\Models\User;

class PodologoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ver podologos');
    }

    public function view(User $user, Podologo $podologo): bool
    {
        return $user->hasPermissionTo('ver podologos');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('crear podologos');
    }

    public function update(User $user, Podologo $podologo): bool
    {
        return $user->hasPermissionTo('editar podologos');
    }

    public function delete(User $user, Podologo $podologo): bool
    {
        return $user->hasPermissionTo('eliminar podologos');
    }
}
