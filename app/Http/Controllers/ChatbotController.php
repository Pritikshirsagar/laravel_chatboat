<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function handle(Request $request)
    {
        $msg = strtolower($request->message);

        if (strpos($msg, 'hello') !== false) {
            return response()->json(['reply' => 'Hi! How can I help you today?']);
        }

        if (strpos($msg, 'price') !== false) {
            return response()->json(['reply' => 'Please tell me product name.']);
        }

        return response()->json(['reply' => 'Sorry, I did not understand.']);
    }
}
