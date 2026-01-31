<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\SurveyQuestion;

class FeedbackController extends Controller
{
    public function show()
    {
        $questions = SurveyQuestion::where('is_active', 1)
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get();

        return view('feedback', compact('questions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'answers' => 'required|array',

            // Client info
            'client_name' => 'nullable|string|max:255',
            'client_age' => 'required|integer|min:1|max:120',
            'client_sex' => 'required|in:Male,Female',
            'client_region' => 'required|string|max:255',
            'service_availed' => 'required|string|max:255',
            'client_date' => 'required|date',
        ]);

        Feedback::create([
            'service_point_id' => 1, // temp
            'ticket_code' => strtoupper(uniqid('FB-')),

            // Survey data
            'rating' => $request->rating,
            'answers' => $request->answers,
            'comment' => $request->comment,
            'system_comment' => $request->system_comment,

            // Client info
            'client_name' => $request->client_name,
            'client_age' => $request->client_age,
            'client_sex' => $request->client_sex,
            'client_region' => $request->client_region,
            'service_availed' => $request->service_availed,
            'client_date' => $request->client_date,

            // System
            'client_timestamp' => now(),
            'ip_address' => $request->ip(),
            'session_hash' => hash('sha256', session()->getId()),
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
