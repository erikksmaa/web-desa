<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Buat akun administrator, termasuk akun pertama di server produksi';

    public function handle(): int
    {
        $data = [
            'name' => trim((string) $this->ask('Nama')),
            'email' => mb_strtolower(trim((string) $this->ask('Email'))),
            'password' => (string) $this->secret('Kata sandi'),
            'password_confirmation' => (string) $this->secret('Ulangi kata sandi'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'confirmed', 'max:255', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        User::create($validator->safe()->only(['name', 'email', 'password']));
        $this->info('Administrator berhasil dibuat.');

        return self::SUCCESS;
    }
}
