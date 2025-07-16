<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function getContact()
    {

        return view('contact.index');
    }

    public function sendMail(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'company_name' => 'required|string',
            'company_size' => 'required|string',
            'product_suite' => 'required|string',
            'plan' => 'required|string',
            'message' => 'required|string',
        ]);

        // Create custom logger instance
        $log = \Log::build([
            'driver' => 'single',
            'path' => storage_path('logs/contacts.log'),
        ]);

        try {
            $log->info('Contact form submitted.', ['data' => $validated]);

            $contact = Contact::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'company_name' => $validated['company_name'],
                'company_size' => $validated['company_size'],
                'product_suite' => $validated['product_suite'],
                'plan' => $validated['plan'],
                'message' => $validated['message'],
            ]);

            $log->info('Contact saved to database.', ['contact_id' => $contact->id]);

            // Send mail
            Mail::to(env('ADMIN_EMAIL'))->send(new ContactMail($validated));
            $log->info('Contact email sent to admin.', ['admin_email' => env('ADMIN_EMAIL')]);

            return redirect()->back()->with('success', 'Your message has been sent successfully!');

        } catch (\Exception $e) {
            $log->error('Contact form submission failed.', [
                'error' => $e->getMessage(),
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
            ]);

            return redirect()->back()->with('error', 'Failed to send your message. Please try again later.');
        }
    }
}
