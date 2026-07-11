<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;

class MessageContactController extends Controller
{
    public function index()
    {
        $messages = MessageContact::latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function show(MessageContact $messageContact)
    {
        $messageContact->update(['lu' => true]);
        return view('admin.messages.show', ['message' => $messageContact]);
    }

    public function destroy(MessageContact $messageContact)
    {
        $messageContact->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message supprimé.');
    }
}