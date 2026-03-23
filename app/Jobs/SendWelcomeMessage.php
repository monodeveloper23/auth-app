<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendWelcomeMessage implements ShouldQueue
{
    use Queueable;

    // saves user so job knows who signed up.
    public function __construct(public User $user)
    {
    }

    // this work runs in backgroud queue.
    public function handle(): void
    {
        Log::info('Welcome job processed for a new user.', [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
        ]);
    }
}
