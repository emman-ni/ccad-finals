<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\DB;

class EmailVerificationService
{
    public function sendNotificationIfUnverified(User $user): bool
    {
        if ($user->hasVerifiedEmail()) {
            return false;
        }

        $user->sendEmailVerificationNotification();

        return true;
    }

    public function verify(User $user): bool
    {
        if ($user->hasVerifiedEmail()) {
            return false;
        }

        $verified = DB::transaction(fn (): bool => $user->markEmailAsVerified());

        if ($verified) {
            event(new Verified($user));
        }

        return $verified;
    }
}
