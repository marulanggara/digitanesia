<footer>
    <div class="cols">
        <div>
            @if ($logo = media(setting('site.logo')))<div class="brand"><img src="{{ $logo }}" alt="{{ setting('site.name') }}" width="176" height="40"></div>@endif
            <p>{{ setting('site.description') }}</p>
            <nav class="social" aria-label="Social media">
                @foreach (\App\Models\Setting::SOCIAL as $k => $label)
                    @if ($u = setting("social.$k"))<a href="{{ $u }}" aria-label="{{ $label }}" target="_blank" rel="noopener">@include('partials.icon', ['i' => $k])</a>@endif
                @endforeach
            </nav>
        </div>
        <div>
            <h2>{{ setting('tech.title', 'Tech stack') }}</h2>
            <ul>@foreach (setting('tech.groups', []) as $g)<li><a href="{{ route('home') }}#tech-stack">{{ $g['area'] }}</a></li>@endforeach</ul>
        </div>
        <div>
            <h2>For clients</h2>
            <ul>
                <li><a href="{{ route('home') }}#services">Services</a></li>
                <li><a href="{{ route('home') }}#tech-stack">Tech stack</a></li>
                <li><a href="{{ route('home') }}#projects">Projects</a></li>
                <li><a href="{{ route('home') }}#contact">Get in touch</a></li>
            </ul>
        </div>
        <div>
            <h2>Company</h2>
            <ul>
                <li><a href="{{ route('home') }}#about">About us</a></li>
                <li><a href="{{ route('home') }}#projects">Our work</a></li>
                <li><a href="{{ route('home') }}#contact">Contact</a></li>
            </ul>
        </div>
        <div class="contact">
            <h2>Contact</h2>
            <ul>
                @if ($v = setting('contact.phone'))<li>@include('partials.icon', ['i' => 'call'])<a href="tel:{{ preg_replace('/[^\d+]/', '', $v) }}">{{ $v }}</a></li>@endif
                @if ($v = setting('contact.email'))<li>@include('partials.icon', ['i' => 'mail'])<a href="mailto:{{ $v }}">{{ $v }}</a></li>@endif
                @if ($v = setting('contact.address'))<li>@include('partials.icon', ['i' => 'pin']){{ $v }}</li>@endif
                @if ($v = setting('contact.hours'))<li>@include('partials.icon', ['i' => 'clock']){{ $v }}</li>@endif
            </ul>
        </div>
    </div>
    <div class="legal"><span>© {{ date('Y') }} {{ setting('site.name') }}. All rights reserved.</span><span>Privacy policy</span><span>Terms of use</span></div>
</footer>
