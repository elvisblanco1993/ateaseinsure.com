<x-mail::message>
Hi there!

You just got a new inquiry from the website form. Please contact them as soon as possible.

- **Name**: {{ $lead->name }}
- **Needs help with**: {{ $lead->request_type .' for '. $lead->insurance_type }}

<x-mail::button :url="route('login')">
Login to see more details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
