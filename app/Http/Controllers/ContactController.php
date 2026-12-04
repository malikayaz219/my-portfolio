<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        // Honeypot tripped: pretend success without storing anything.
        if (filled($request->input('website'))) {
            return back()->with('success', 'Thanks! We will reply within 24 hours.');
        }

        $message = ContactMessage::create([
            ...$request->safe()->except('website'),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        // A mail failure must never lose the message: it is already saved.
        try {
            Mail::to(config('portfolio.notify_email'))->send(new ContactReceived($message));
        } catch (\Throwable $e) {
            Log::error('Contact mail failed: '.$e->getMessage(), ['contact_message_id' => $message->id]);
        }

        return back()->with('success', 'Thanks! We will reply within 24 hours.');
    }
}
