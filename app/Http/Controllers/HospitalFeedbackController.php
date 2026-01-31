<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HospitalFeedback;
use App\Models\HospitalSurveyQuestion;

class HospitalFeedbackController extends Controller
{

    public function show()
    {
        $questions = HospitalSurveyQuestion::where('is_active', 1)
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get();

        return view('hospital_feedback', compact('questions'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'overall_rating' => 'required|integer|min:1|max:5',
            'answers' => 'required|array',
            'patient_name' => 'nullable|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'sex' => 'required|in:Male,Female',
            'region' => 'required|string|max:255',
            'patient_type' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'visit_date' => 'required|date',
        ]);

        HospitalFeedback::create([
            'service_point_id' => 1, // temporary placeholder
            'qr_code_id' => null,    // optional, can fill dynamically later
            'ticket_code' => strtoupper(uniqid('HF-')),

            // Demographics
            'patient_name' => $request->patient_name,
            'age' => $request->age,
            'sex' => $request->sex,
            'region' => $request->region,
            'patient_type' => $request->patient_type,
            'department' => $request->department,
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
