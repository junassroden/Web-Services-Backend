<x-mail::message>
# Thanks, {{ $inquiry->name }}!

JR Web Services received your message and will reply soon.

<x-mail::panel>
{!! nl2br(e(\Illuminate\Support\Str::limit($inquiry->message, 600))) !!}
</x-mail::panel>

Need a faster answer? You can also message us on Messenger.

<x-mail::button :url="$messenger">
Message us on Messenger
</x-mail::button>

JR Web Services<br>
<a href="{{ $siteUrl }}">{{ preg_replace('#^https?://#', '', $siteUrl) }}</a>
</x-mail::message>
