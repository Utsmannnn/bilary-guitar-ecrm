<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $sessions = ChatMessage::select('session_id')
            ->distinct()
            ->pluck('session_id');

        $activeSession = $request->query('session', $sessions->first());
        $messages = collect();

        if ($activeSession) {
            ChatMessage::where('session_id', $activeSession)
                ->where('sender_type', 'pelanggan')
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $messages = ChatMessage::with('user')
                ->where('session_id', $activeSession)
                ->orderBy('created_at')
                ->get();
        }

        return view('admin.chat.index', compact('sessions', 'activeSession', 'messages'));
    }

    public function reply(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:64'],
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        ChatMessage::create([
            'session_id' => $validated['session_id'],
            'user_id' => Auth::id(),
            'sender_type' => 'admin',
            'message' => $validated['message'],
            'is_read' => true,
            'created_at' => now(),
        ]);

        return redirect()->route('admin.chat.index', ['session' => $validated['session_id']])
            ->with('success', 'Balasan terkirim.');
    }
}
