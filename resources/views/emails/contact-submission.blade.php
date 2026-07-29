@component('mail::message')
# New Contact Message

You have received a new contact submission from your portfolio website.

**Name:** {{ $contactMessage->name }}
**Email:** {{ $contactMessage->email }}
**Subject:** {{ $contactMessage->subject }}

**Message:**
{{ $contactMessage->message }}

@component('mail::button', ['url' => url('/admin/messages')])
View Message in Admin
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
