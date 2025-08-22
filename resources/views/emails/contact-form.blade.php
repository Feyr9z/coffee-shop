@component('mail::message')
# New Message from {{ $data['name'] }}

@component('mail::panel')
**Subject:** {{ $data['subject'] }}

{{ $data['message'] }}

---
**Contact Details**
Email: {{ $data['email'] }}
@endcomponent

Thank you for reaching out to us. We'll get back to you shortly.

Best regards,
{{ config('app.name') }} Team
@endcomponent
