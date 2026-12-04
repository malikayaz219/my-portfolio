<x-mail::message>
# New website enquiry

**Name:** {{ $contact->name }}
**Email:** {{ $contact->email }}
**Phone:** {{ $contact->phone ?: 'n/a' }}
**Company:** {{ $contact->company ?: 'n/a' }}
**Service:** {{ $contact->service ?: 'n/a' }}
**Budget:** {{ $contact->budget ?: 'n/a' }}

---

{{ $contact->message }}

Reply directly to this email to answer {{ $contact->name }}.
</x-mail::message>
