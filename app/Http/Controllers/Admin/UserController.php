<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email:rfc,dns|lowercase|max:255|unique:users,email',
        'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
    ], [
        'name.required' => 'Le nom est obligatoire.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'L\'email doit être une adresse valide.',
        'email.lowercase' => 'L\'email doit être écrit en minuscules.',
        'email.unique' => 'Cet email est déjà utilisé par un autre compte.',
        'password.required' => 'Le mot de passe est obligatoire.',
        'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'password.mixed' => 'Le mot de passe doit contenir au moins une majuscule et une minuscule.',
        'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        'password.symbols' => 'Le mot de passe doit contenir au moins un symbole (ex: !, @, #).',
    ]);

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'is_admin' => true,
    ]);

    return redirect()->route('admin.users.index')->with('success', 'Compte administrateur créé.');
}

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Compte supprimé.');
    }
}