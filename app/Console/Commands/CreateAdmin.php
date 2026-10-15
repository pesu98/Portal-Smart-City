<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {--username= : Optional unique username (letters, numbers, dots, underscores or hyphens)}';
    protected $description = 'Create an administrator account (no public registration)';

    public function handle(): int
    {
        $data = [
            'username' => $this->option('username') ? strtolower(trim($this->option('username'))) : null,
            'name' => $this->ask('Administrator name'),
            'email' => $this->ask('Administrator email'),
            'password' => $this->secret('Password (at least 12 characters)'),
            'password_confirmation' => $this->secret('Confirm password'),
        ];
        $validator = Validator::make($data, [
            'username' => ['nullable', 'string', 'min:3', 'max:64', 'regex:/^[a-z0-9_.-]+$/', 'unique:users,username'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) $this->error($error);
            return self::FAILURE;
        }
        User::create(collect($validator->validated())->except('password_confirmation')->all());
        $this->info('Administrator created. Sign in at '.route('login'));
        return self::SUCCESS;
    }
}
