<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Validate incoming data.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:15', 'regex:/^([0-9\s\-\+\(\)]*)$/'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please provide a valid email address.',
            'subject.required' => 'Please enter the subject of your enquiry.',
            'message.required' => 'Please enter your message.',
            'message.max' => 'Your message cannot exceed 10,000 characters.',
        ]);

        try {

            DB::transaction(function () use ($validated) {

                Contact::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'subject' => $validated['subject'],
                    'message' => $validated['message'],
                ]);

            });

            return redirect()
                ->route('contact')
                ->with('success', 'Thank you for contacting Jadeite Africa. Your enquiry has been received. Our team will get back to you shortly.');

        } catch (Throwable $exception) {

            // Log the actual exception for debugging.
            Log::error('Contact form submission failed.', [
                'email' => $validated['email'] ?? null,
                'exception' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'We could not process your enquiry at this time. Please try again later.');
        }
    }
}
