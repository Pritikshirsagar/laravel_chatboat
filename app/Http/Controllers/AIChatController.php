<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIChatController extends Controller
{
    public function chat(Request $request)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json'
            ])->post('https://api.openai.com/v1/chat/completions', [
                "model" => "gpt-4.1",
                "messages" => [
                    ["role" => "user", "content" => $request->message]

                ]
                
            ]);

            return response()->json([
                "reply" => $response->json()['choices'][0]['message']['content']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                "reply" => "Error occurred: " . $e->getMessage()
            ]);
        }
    }
}
