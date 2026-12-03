<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;

class ChatHistoryController extends Controller
{
    public function index(Request $request)
    {
        $messages = ChatMessage::where('user_id', $request->user()->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'role', 'message', 'created_at']);

        return response()->json(['data' => $messages]);
    }

    public function destroy(Request $request)
    {
        ChatMessage::where('user_id', $request->user()->id)->delete();

        return response()->json(['message' => 'Riwayat chat dihapus']);
    }
}