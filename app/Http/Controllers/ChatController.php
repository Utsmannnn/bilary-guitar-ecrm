<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    private function currentSessionId(Request $request): string
    {
        if (Auth::check()) {
            return 'user-' . Auth::id();
        }
        return 'guest-' . $request->session()->getId();
    }

    public function index(Request $request)
    {
        $sessionId = $this->currentSessionId($request);
        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at')
            ->get();

        return view('chat.index', compact('messages'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        ChatMessage::create([
            'session_id' => $this->currentSessionId($request),
            'user_id' => Auth::id(),
            'sender_type' => 'pelanggan',
            'message' => $validated['message'],
            'is_read' => false,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Pesan terkirim ke tim Bilary Guitar.');
    }
}
