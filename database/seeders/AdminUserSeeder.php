<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'germanchillihuani3@gmail.com';

        if (User::where('email', $email)->exists()) {
            throw new RuntimeException(
                'El usuario administrador ya existe.'
            );
        }

        $password = $this->command->secret(
            'Escribe la contraseña del administrador:'
        );

        $confirmation = $this->command->secret(
            'Confirma la contraseña:'
        );

        if (!$password || strlen($password) < 12) {
            throw new RuntimeException(
                'La contraseña debe tener al menos 12 caracteres.'
            );
        }

        if ($password !== $confirmation) {
            throw new RuntimeException(
                'Las contraseñas no coinciden.'
            );
        }

        $administrador = User::create([
            'name' => 'Germán Chillihuani Gonzalo',
            'email' => $email,
            'password' => Hash::make($password),
            'activo' => true,
        ]);

        $rol = Role::where('nombre', 'Administrador')->firstOrFail();

        $administrador->roles()->attach($rol->id);

        $this->command->info(
            'Usuario administrador creado correctamente.'
        );
    }
}
