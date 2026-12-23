<header id="top">
    <nav>
        <a class="home" href="{{ route('home') }}">
            @if ($logo = media(setting('site.logo')))<img src="{{ $logo }}" alt="{{ setting('site.name') }}" width="141" height="32">@else{{ setting('site.name') }}@endif
        </a>
        <div id="menu"><a href="{{ route('home') }}#about">About</a><a href="{{ route('home') }}#services">Services</a><a href="{{ route('home') }}#projects">Projects</a><a class="btn menu-cta" href="https://wa.me/62895636208308" target="_blank" rel="noopener">Contact us</a></div>
        <a class="btn ghost" href="https://wa.me/62895636208308" target="_blank" rel="noopener">Contact us @include('partials.icon', ['i' => 'up'])</a>
        <button class="menu" type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu"><i></i><i></i><i></i></button>
    </nav>
</header>
