<?php

namespace App\Policies;

use App\Models\Incubation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Gate;

class IncubationPolicy
{
    use HandlesAuthorization;

    public function viewDashboard(User $user, Incubation $startup): bool
    {
        if (Gate::forUser($user)->allows('internal-access')) {
            return true;
        }

        return $startup->cofounders()->where('email', $user->email)->exists();
    }
}
