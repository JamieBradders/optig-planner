<x-mail::message>
# Join your family

{{ $sender }} invited you to {{ config('app.name') }}, where your family keeps its plans.

<x-mail::button :url="$url">
Join your family
</x-mail::button>

The link works once, until {{ $expiresOn }}. If you weren’t expecting it, you can ignore this email.
</x-mail::message>
