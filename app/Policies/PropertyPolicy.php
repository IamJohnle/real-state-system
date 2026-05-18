<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function modify(User $user, Property $property): bool
    {
        return $user->id === $property->seller_id;
    }
}
