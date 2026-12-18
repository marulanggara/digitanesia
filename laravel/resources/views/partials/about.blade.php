<section class="about" id="about">
    <div class="about-head">
        <h2>{{ setting('about.title') }}</h2>
        <div class="blocks" aria-hidden="true">@foreach (['a', 'k', 't2', 't1', 'k', 'a', 't3', 'a', 'k'] as $b)<i class="{{ $b }}"></i>@endforeach</div>
    </div>
    <div class="about-copy">
        <p>{{ setting('about.text_1') }}</p>
        <p>{{ setting('about.text_2') }}</p>
    </div>
    <ul class="about-points" role="list">
        @foreach (setting('about.points', []) as $p)
            <li>@include('partials.icon', ['i' => 'check']){{ $p }}</li>
        @endforeach
    </ul>
</section>
