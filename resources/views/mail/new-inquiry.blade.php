<x-mail::message>
# New inquiry from the website

**{{ $inquiry->name }}** sent a message through the contact form.

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $inquiry->name }} |
| **Email** | {{ $inquiry->email }} |
| **Phone** | {{ $inquiry->phone ?: '—' }} |
| **Business** | {{ $inquiry->business_name ?: '—' }} |
| **Service** | {{ $inquiry->package?->name ?? 'Not sure yet' }} |
| **Budget** | {{ $inquiry->budget ?: '—' }} |
| **Received** | {{ $inquiry->created_at->timezone('Asia/Manila')->format('M j, Y g:i A') }} |
</x-mail::table>

**Message**

<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

Just hit **Reply** to answer {{ $inquiry->name }} directly.

<x-mail::button :url="$adminUrl">
Open in admin
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
