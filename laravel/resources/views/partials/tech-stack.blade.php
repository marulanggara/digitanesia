<section id="tech-stack">
    <div class="svc-head">
        <h2>{{ setting('tech.title') }}</h2>
        <p>{{ setting('tech.subtitle') }}</p>
    </div>
    <ul class="stack" role="list">
        @foreach (setting('tech.groups', []) as $g)
            <li>
                <h3>{{ $g['area'] }}</h3>
                <ul class="tags" role="list">@foreach ($g['items'] ?? [] as $t)@if ($img = media($t['image'] ?? null))<li class="logo" tabindex="0"><img src="{{ $img }}" alt="" width="24" height="24" loading="lazy"><span>{{ $t['name'] }}</span></li>@else<li>{{ $t['name'] }}</li>@endif@endforeach</ul>
            </li>
        @endforeach
    </ul>
</section>
