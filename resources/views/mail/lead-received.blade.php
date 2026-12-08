<x-mail::message>
# New lead

Someone left their details on {{ config('site.domain') }}. Reply to this email to reach them.

<x-mail::panel>
**Name:** {{ $name }}<br>
**Email:** {{ $email }}<br>
**Page:** {{ $pageUrl }}<br>
**Time:** {{ $receivedAt->format('D j M Y, H:i T') }}
</x-mail::panel>
</x-mail::message>
