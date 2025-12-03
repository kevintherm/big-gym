<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AssignAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:assign-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->ask('Enter email');

        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error('User not found! Please register first.');
            return 1;
        }

        if ($user->role === User::ROLE_ADMIN) {
            $user->role = User::ROLE_PUBLIC;
            $user->save();

            $this->info("$user->email is no longer an Admin.");
            
            return 0;
        }

        $user->role = User::ROLE_ADMIN;
        $user->save();

        $this->info("$user->email is now Admin.");

        return 0;
    }
}
