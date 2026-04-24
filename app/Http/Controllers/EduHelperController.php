<?php

namespace App\Http\Controllers;

use App\AiAgents\EduHelperAgent;
use Illuminate\Http\Request;

class EduHelperController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);


        $agent = new EduHelperAgent(session()->getId());

        try {
            $response = $agent->respond($request->message);
            return response()->json([
                'response' => $response,
            ]);
        }
        catch (\Exception $e) {
            // Fallback for testing when API quota is hit
            if (str_contains($e->getMessage(), '429') || str_contains($e->getMessage(), 'quota')) {
                return response()->json([
                    'response' => "[(TEST MODE)] I'm currently in test mode due to API limits. I can only say: The Solar System is amazing! Fractions are parts of a whole! Water cycle is about evaporation and rain! 😊",
                ]);
            }

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
