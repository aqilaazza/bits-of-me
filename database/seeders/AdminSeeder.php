<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Create the initial administrator account if it does not already exist.
     */
    public function run(): void
    {
        $name = trim((string) config('admin.initial.name'));
        $email = Str::lower(trim((string) config('admin.initial.email')));
        $password = (string) config('admin.initial.password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:12'],
            ],
        );

        if ($validator->fails()) {
            throw new RuntimeException(
                'Initial administrator configuration is invalid: '.$validator->errors()->first()
            );
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->command?->warn('An account with the configured email already exists. No changes were made.');

            return;
        }

        $admin = new User;
        $admin->name = $name;
        $admin->email = $email;
        $admin->password = Hash::make($password);
        $admin->is_admin = true;
        $admin->email_verified_at = now();
        $admin->save();

        $this->command?->info('Initial administrator account created.');
    }
}
