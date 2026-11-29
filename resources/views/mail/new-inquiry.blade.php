<x-mail::message>
# New inquiry from the website

**{{ $inquiry->name }}** sent a message through the **{{ strtolower($source) }}**.

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $inquiry->name }} |
| **Email** | {{ $inquiry->email }} |
| **Phone** | {{ $inquiry->phone ?: '—' }} |
| **Business** | {{ $inquiry->business_name ?: '—' }} |
| **Package** | {{ $inquiry->package?->name ?? 'General' }} |
| **Budget** | {{ $inquiry->budget ?: '—' }} |
| **Source** | {{ $source }} |
| **Received** | {{ $inquiry->created_at->timezone('Asia/Manila')->format('M j, Y g:i A') }} (Manila) |
</x-mail::table>

**Message**

<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

Just hit **Reply** to answer {{ $inquiry->name }} directly.

<x-mail::button :url="$adminUrl">
View in admin
</x-mail::button>
</x-mail::message>
