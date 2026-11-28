<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an administrator account';

    public function handle(): int
    {
        $data = [
            'username' => $this->ask('Admin username'),
            'password' => $this->secret('Admin password'),
            'password_confirmation' => $this->secret('Confirm password'),
        ];

        $validator = Validator::make($data, [
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'unique:admins,username',
            ],
            'password' => [
                'required',
                'string',
                'max:72',
                'confirmed',
                Password::min(12)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        Admin::create([
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);

        $this->info('Admin created successfully.');

        return self::SUCCESS;
    }
}