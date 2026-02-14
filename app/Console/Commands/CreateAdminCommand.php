<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=admin@planify.com} {--password=admin123} {--name=Administrateur}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un compte administrateur';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');
        $name = $this->option('name');

        // Check if admin already exists
        $adminExists = User::where('email', $email)->exists();

        if ($adminExists) {
            $this->warn("Un utilisateur avec l'email {$email} existe déjà.");
            
            if ($this->confirm('Voulez-vous réinitialiser le mot de passe ?')) {
                $user = User::where('email', $email)->first();
                $user->update([
                    'password' => Hash::make($password),
                    'role' => 'admin'
                ]);
                $this->info("✅ Mot de passe réinitialisé avec succès pour {$email}!");
                $this->info("Email: {$email}");
                $this->info("Password: {$password}");
                return 0;
            }
            
            return 1;
        }

        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);

            $this->info("✅ Compte admin créé avec succès!");
            $this->info("Email: {$email}");
            $this->info("Password: {$password}");
            $this->info("Vous pouvez maintenant vous connecter avec ces identifiants.");
            
            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de la création du compte admin: " . $e->getMessage());
            return 1;
        }
    }
}
