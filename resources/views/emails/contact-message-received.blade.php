<x-mail::message>
# New contact message for {{ $siteName }}

**From:** {{ $contactMessage->name }} ({{ $contactMessage->email }})

**Subject:** {{ $contactMessage->subject }}

{{ $contactMessage->message }}

{{ $siteName }}
</x-mail::message>
