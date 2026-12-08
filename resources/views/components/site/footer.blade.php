{{-- How every page ends: the one thing to do next, where else to find me, then the small print. --}}
<footer class="wrap">
    <div id="contact" x-reveal class="final rise">
        <p class="tag">Let's keep in touch</p>
        <x-ui.title text="Have an app in mind?" />
        <p>Book a call and tell me what you're building.</p>
        <x-site.book-call />
        <x-site.socials />
    </div>

    <p class="copy tag">© {{ now()->year }} {{ config('site.name') }} · <a href="{{ route('feed') }}">RSS</a></p>
</footer>
