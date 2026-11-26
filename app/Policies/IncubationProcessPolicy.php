<?php

namespace App\Policies;

use App\Models\IncubationProcess;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Gate;

class IncubationProcessPolicy
{
    use HandlesAuthorization;

    public function review(User $user, IncubationProcess $process): bool
    {
        return Gate::forUser($user)->allows('internal-access');
    }
}
