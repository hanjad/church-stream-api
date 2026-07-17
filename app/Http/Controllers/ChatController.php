<?php
namespace App\Http\Controllers;

use App\Events\ChatMessageBroadcast;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'message' => 'required|string|max:500',
        ]);

        broadcast(new ChatMessageBroadcast('web', $validated['username'], $validated['message']));

        return response()->json(['status' => 'sent']);
    }
}