<x-mail::message>
# New contact message

**Your name:** {{ $contact['name'] }}
**Your email address:** {{ $contact['email'] }}
**Subject:** {{ $contact['subject'] }}

{{ $contact['message'] }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
