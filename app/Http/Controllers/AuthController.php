<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Vérifier si c'est l'email admin et créer le compte s'il n'existe pas
        if ($credentials['email'] === 'admin@planify.com' && $credentials['password'] === 'admin123') {
            $admin = User::where('email', 'admin@planify.com')->first();
            
            if (!$admin) {
                // Créer le compte admin s'il n'existe pas
                $admin = User::create([
                    'name' => 'Administrateur',
                    'email' => 'admin@planify.com',
                    'password' => Hash::make('admin123'),
                    'role' => 'admin',
                ]);
            } else {
                // S'assurer que le rôle est admin et le mot de passe est correct
                if ($admin->role !== 'admin') {
                    $admin->update(['role' => 'admin']);
                }
                // Réinitialiser le mot de passe si nécessaire
                if (!Hash::check('admin123', $admin->password)) {
                    $admin->update(['password' => Hash::make('admin123')]);
                }
            }
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Redirection selon le rôle
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role === 'creator') {
                return redirect()->intended('/creator/dashboard');
            } else {
                return redirect()->intended('/user/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
