<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        // User must be verified to create reviews
        return $user->hasVerifiedEmail();
    }

    public function delete(User $user, Review $review): bool
    {
        // User can delete their own review or admin can delete any review
        return $user->id === $review->user_id || $user->isAdmin();
    }
}