<?php

namespace App\Http\Controllers;

use App\Events\UserEvent;
use Illuminate\Http\Request;
use App\Models\Chat;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function post(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);
        $name = Auth::user()->name;
        $chat = Chat::create([
            'message' => $request->message,
            'sender_id' => Auth::id(),
        ]);
        if ($chat) {
            event(new UserEvent($chat,$name));
            return response()->json([
                'success' => true,
                'chat' => $chat
            ]);
        }
    }
    public  function get()
    {
        $chats = Chat::with('users')->get();
        return view('welcome', compact('chats'));
    }
}
