<?php

namespace App\Http\Controllers;

use App\Models\MessageContact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'sujet' => 'nullable|string|max:255',
            'message' => 'required|string'],
            [
    'email.required' => 'L\'email est obligatoire.',
    'email.email' => 'L\'email doit être une adresse valide.',
    'email.lowercase' => 'L\'email doit être écrit en minuscules.',
]);


        MessageContact::create($validated);

        return back()->with('success', 'Votre message a bien été envoyé, merci !');
    }
}