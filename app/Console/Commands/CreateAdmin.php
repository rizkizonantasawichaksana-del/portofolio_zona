<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create or promote an administrator account';

    public function handle(): int
    {
        $name = $this->ask('Nama admin');
        $email = $this->ask('Email admin');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255']]
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $existing = User::where('email', $email)->first();
        if ($existing && ! $existing->is_admin && ! $this->confirm('Akun ini sudah ada. Promosikan menjadi admin?')) {
            $this->info('Tidak ada perubahan.');

            return self::SUCCESS;
        }

        $password = $this->secret('Password admin (minimal 12 karakter)');
        $passwordConfirmation = $this->secret('Ulangi password admin');

        if (! is_string($password) || strlen($password) < 12 || $password !== $passwordConfirmation) {
            $this->error('Password harus minimal 12 karakter dan kedua input harus sama.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        $this->info("Admin {$email} berhasil disiapkan.");

        return self::SUCCESS;
    }
}
