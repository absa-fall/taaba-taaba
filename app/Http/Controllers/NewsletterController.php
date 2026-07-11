<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletter_subscribers,email'],
            [
    'email.required' => 'L\'email est obligatoire.',
    'email.email' => 'L\'email doit être une adresse valide.',
    'email.lowercase' => 'L\'email doit être écrit en minuscules.',
]);

        NewsletterSubscriber::create($validated);

        return back()->with('success', 'Merci pour votre inscription à la newsletter !');
    }
}