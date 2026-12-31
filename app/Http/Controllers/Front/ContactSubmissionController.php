<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;

class ContactSubmissionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'first-name' => 'required|string|max:255',
            'last-name' => 'nullable|string|max:255',
            'your-phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'your-company' => 'nullable|string|max:255',
            'your-email' => 'required|email|max:255',
            'country' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'IntrestedButton' => 'required|array|min:1',
            'IntrestedButton.*' => 'required|string|max:255',
            'your-message' => 'nullable|string|max:2000',
            'your-consent' => 'required|array|min:1',
        ]);

        ContactSubmission::create([
            'first_name' => $data['first-name'],
            'last_name' => $data['last-name'] ?? null,
            'phone' => $data['your-phone'],
            'company' => $data['your-company'] ?? null,
            'email' => $data['your-email'],
            'country' => $data['country'] ?? null,
            'budget' => $data['budget'] ?? null,
            'interested_in' => $data['IntrestedButton'] ?? [],
            'message' => $data['your-message'] ?? null,
            'consent' => true,
            'source_url' => url()->previous(),
        ]);

        return redirect()->back()->with('success', 'Thanks for reaching out — we\'ll be in touch shortly.');
    }
}
