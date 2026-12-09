<?php

namespace App\Policies;

use App\Models\Element;
use App\Models\User;

class ElementPolicy
{
    public function view(User $user, Element $element): bool
    {
        return $element->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->elements()->count() < (int) config('meinspace.max_elements', 7);
    }

    public function update(User $user, Element $element): bool
    {
        return $element->user_id === $user->id;
    }

    public function delete(User $user, Element $element): bool
    {
        return $element->user_id === $user->id;
    }
}
