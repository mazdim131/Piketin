<?php

namespace App\Http\Controllers;

use App\Models\MessageContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageContactControler extends Controller
{
    public function message(Request $request)
    {
        $user = Auth::user();

        if (! Auth::check()) {
            return back()->with('error', 'Anda harus login terlebih dahulu!');
        }

        $validated = $request->validate([
            'message' => ['nullable', 'string'],
        ]);

        $inmessage = $request->input('message');

        MessageContact::create([
            'id_user' => $user->id,
            'message' => $inmessage,
        ]);

        $message = 'Pesan terkirim!';

        return back()->with('success', $message);
    }
}
