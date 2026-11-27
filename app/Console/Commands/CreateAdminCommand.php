<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'biblioteca:crear-admin {email? : Correo electrónico del administrador} {--name= : Nombre completo del administrador} {--password= : Contraseña}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea un usuario administrador para la Biblioteca Digital Institucional';

    /**
     * Execute the console command.
     */
    public function handle(AuditoriaService $auditoria): int
    {
        $this->info('=== Creación de Administrador Institucional ===');

        $email = $this->argument('email') ?: $this->ask('Ingrese el correo electrónico del administrador:');
        $email = strtolower(trim($email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('El correo electrónico ingresado no tiene un formato válido.');
            return 1;
        }

        if (User::where('email', $email)->exists()) {
            $this->error("Ya existe una cuenta registrada con el correo {$email}.");
            return 1;
        }

        $name = $this->option('name') ?: $this->ask('Ingrese los nombres del administrador:', 'Administrador');
        $lastName = $this->ask('Ingrese los apellidos del administrador:', 'Institucional');

        $password = $this->option('password') ?: $this->secret('Ingrese una contraseña segura (mínimo 8 caracteres):');

        if (strlen($password) < 8) {
            $this->error('La contraseña debe tener como mínimo 8 caracteres.');
            return 1;
        }

        $admin = User::create([
            'name' => trim($name),
            'last_name' => trim($lastName),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'ADMINISTRADOR',
            'is_active' => true,
            'email_verified_at' => now(),
            'terms_accepted_at' => now(),
        ]);

        $auditoria->registrar(
            $admin->id,
            'ADMIN_CREATED_CLI',
            "Administrador {$email} generado mediante comando Artisan.",
            'User',
            $admin->id,
            'CLI'
        );

        $this->info("¡Administrador {$email} creado con éxito!");
        $this->table(
            ['ID', 'Nombre Completo', 'Correo', 'Rol', 'Estado'],
            [[$admin->id, $admin->full_name, $admin->email, $admin->role, 'ACTIVO']]
        );

        return 0;
    }
}
