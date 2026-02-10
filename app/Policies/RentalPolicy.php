<?php

namespace App\Policies;

use App\Models\Rental;
use App\Models\User;

class RentalPolicy
{
    public function view(User $user, Rental $rental)
    {
        return true;
    }

    public function update(User $user, Rental $rental)
    {
        return $user->id === $rental->user_id;
    }

    public function delete(User $user, Rental $rental)
    {
        return $user->id === $rental->user_id;
    }
}
