<section class="hero">
    <div class="hero-text">
        <h1>{{ setting('hero.title') }} <span>{{ setting('hero.accent') }}</span></h1>
        <p>{{ setting('hero.subtitle') }}</p>
        <div class="actions">
            <a class="btn" href="#projects">See our projects @include('partials.icon', ['i' => 'up'])</a>
            <a class="btn ghost" href="#contact">Get in touch @include('partials.icon', ['i' => 'arrow'])</a>
        </div>
    </div>
    @if ($img = media(setting('hero.image')))<img class="mascot" src="{{ $img }}" width="1100" height="890" fetchpriority="high" alt="{{ setting('hero.image_alt') }}">@endif
    @if ($caps = setting('capabilities'))
        <div class="caps">
            <div class="caps-title">
                <span class="mono">Capabilities</span>
                <h2>What we build</h2>
            </div>
            <ul role="list">
                @foreach ($caps as $c)
                    <li>
                        <span class="ico" aria-hidden="true">@include('partials.icon', ['i' => ['window', 'mobile', 'layers'][$loop->index] ?? 'layers'])</span>
                        <div><span class="mono">{{ sprintf('%02d', $loop->iteration) }}</span><strong>{{ $c['title'] }}</strong><span>{{ $c['subtitle'] }}</span></div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</section>
