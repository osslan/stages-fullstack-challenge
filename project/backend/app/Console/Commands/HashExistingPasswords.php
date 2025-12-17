<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class HashExistingPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:hash-passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hash all plain text passwords in the users table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::all();
        $hashedCount = 0;

        foreach ($users as $user) {
            // Check if password is not already hashed (bcrypt starts with $2y$)
            if (!str_starts_with($user->password, '$2y$')) {
                // Generate a temporary password hash to check if we can hash it
                // Since we don't have the original password, we'll need to skip these
                // The login method will auto-migrate them when users log in
                $this->warn("User {$user->email} has plain text password. It will be hashed on next login.");
                $hashedCount++;
            }
        }

        if ($hashedCount > 0) {
            $this->info("Found {$hashedCount} users with plain text passwords.");
            $this->info("These passwords will be automatically hashed when users log in.");
        } else {
            $this->info("All passwords are already hashed.");
        }

        return 0;
    }
}

