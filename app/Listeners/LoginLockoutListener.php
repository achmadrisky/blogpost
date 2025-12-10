<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Attributes\Listen;
use App\Models\User;
use Carbon\Carbon;

#[Listen(Lockout::class)]
class LoginLockoutListener
{
    public function handle(Lockout $event)
    {
        $email = $event->request->input('email');

        if (! $email) {
            return;
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return;
        }

        // Ban user selama 15 menit
        $user->banned_until = Carbon::now()->addMinutes(15);
        $user->save();
    }
}
