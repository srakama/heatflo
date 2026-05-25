<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteAdminUser extends Command
{
    protected $signature = 'heatflo:promote-admin {email : The user email to promote}';

    protected $description = 'Grant admin panel access to a user (is_admin + admin role)';

    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $this->error("No user found with email: {$email}");

            return self::FAILURE;
        }

        $user->forceFill([
            'is_admin' => true,
            'role' => User::ROLE_ADMIN,
        ])->save();

        $this->info("Promoted {$user->email} — admin panel access enabled.");

        return self::SUCCESS;
    }
}
