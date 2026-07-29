<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Mail\ContactSubmissionMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function getMessages()
    {
        return ContactMessage::orderBy('created_at', 'desc')->get();
    }

    public function submitMessage(array $data): ContactMessage
    {
        $message = ContactMessage::create($data);

        try {
            Mail::to('muhammadayaz0764@gmail.com')->send(new ContactSubmissionMail($message));
        } catch (\Exception $e) {
            Log::error('Failed to send contact notification email: ' . $e->getMessage());
        }

        return $message;
    }

    public function markAsRead(ContactMessage $message): ContactMessage
    {
        $message->update(['is_read' => true]);
        return $message;
    }

    public function deleteMessage(ContactMessage $message): bool
    {
        return $message->delete();
    }
}
