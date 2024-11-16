<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateFilamentUser extends Command
{
    protected $signature = 'make:filament-user';
    protected $description = 'Create a new user for Filament admin panel';

    public function handle()
    {
        $user = User::create([
            'name' => $this->ask('Name'),
            'email' => $this->ask('Email'),
            'password' => Hash::make($this->secret('Password')),
            'role' => 'admin',
            'phone' => $this->ask('Téléphone')
        ]);

        $this->info('User created successfully.');
        $this->table(
            ['Name', 'Email', 'Role'],
            [[$user->name, $user->email, $user->role]]
        );

        return Command::SUCCESS;
    }
}
