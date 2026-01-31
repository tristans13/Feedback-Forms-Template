<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RetailFeedback;
use App\Models\RetailSurveyQuestion;

class RetailFeedbackController extends Controller
{
    public function show()
    {
        $questions = RetailSurveyQuestion::where('is_active', 1)
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get();

        return view('retail_feedback', compact('questions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'overall_rating' => 'required|integer|min:1|max:5',
            'answers' => 'required|array',
            'customer_name' => 'nullable|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'sex' => 'required|in:Male,Female',
            'region' => 'required|string|max:255',
            'customer_type' => 'required|string|max:255',
            'store_department' => 'required|string|max:255',
            'visit_date' => 'required|date',
        ]);

        RetailFeedback::create([
            'service_point_id' => 1, 
            'qr_code_id' => null,    
            'ticket_code' => strtoupper(uniqid('RF-')),

            // Customer info
            'customer_name' => $request->customer_name,
            'age' => $request->age,
            'sex' => $request->sex,
            'region' => $request->region,
            'customer_type' => $request->customer_type,
            'store_department' => $request->store_department,
            'visit_date' => $request->visit_date,

            // Survey responses
            'answers' => $request->answers,
            'rating' => $request->overall_rating,
            'comments' => $request->comments,
            'system_comment' => $request->system_comment,

            // System
            'client_timestamp' => now(),
            'ip_address' => $request->ip(),
            'session_hash' => hash('sha256', session()->getId()),
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
