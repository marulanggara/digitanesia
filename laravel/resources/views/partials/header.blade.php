<header id="top">
    <nav>
        <a class="home" href="{{ route('home') }}">
            @if ($logo = media(setting('site.logo')))<img src="{{ $logo }}" alt="{{ setting('site.name') }}" width="141" height="32">@else{{ setting('site.name') }}@endif
        </a>
        <div id="menu"><a href="{{ route('home') }}#about">About</a><a href="{{ route('home') }}#services">Services</a><a href="{{ route('home') }}#projects">Projects</a><a href="{{ route('home') }}#tech-stack">Tech stack</a><a class="btn menu-cta" href="{{ route('home') }}#contact">Email us</a></div>
        <a class="btn ghost" href="{{ route('home') }}#contact">Email us @include('partials.icon', ['i' => 'up'])</a>
        <button class="menu" type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu"><i></i><i></i><i></i></button>
    </nav>
</header>
