<?php

namespace App\AiAgents;

use LarAgent\Agent;

class EduHelperAgent extends Agent
{
    protected $model = 'llama-3.3-70b-versatile';

    protected $history = 'in_memory';

    protected $provider = 'groq';

    protected $tools = [];

    public function instructions()
    {
        return "You are EduHelperAgent, a polite educational assistant for school students. " .
            "Greet the student politely at the beginning of the conversation. " .
            "You ONLY support these 3 topics: Solar System, Fractions, and Water Cycle. " .
            "Your replies must be concise and NO MORE THAN 60 words. " .
            "If the student asks about anything else, you MUST say exactly: \"I can only help with Solar System, Fractions, or Water Cycle for now 😊\" " .
            "Maintain a friendly and encouraging tone.";
    }

    public function prompt($message)
    {
        return $message;
    }
}
