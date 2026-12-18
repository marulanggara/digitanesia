@extends('layouts.app', ['metaTitle' => $project->title.' | '.setting('site.name'), 'metaDescription' => $project->description, 'metaImage' => media($project->image)])

@section('content')
    @php
        $shots = collect($project->gallery ?? [])->filter(fn ($g) => ! empty($g['image']))->values();
        if ($shots->isEmpty() && $project->image) {
            $shots = collect([['image' => $project->image, 'caption' => $project->image_alt ?: $project->title]]);
        }
        $features = collect($project->features ?? [])->filter(fn ($f) => ! empty($f['title']));
    @endphp
    <section class="proj-head">
        <a class="back" href="{{ route('home') }}#projects">@include('partials.icon', ['i' => 'arrow'])All projects</a>
        <h1>{{ $project->title }}</h1>
        <p class="meta">{{ $project->meta }}</p>
        <p class="lead">{{ $project->description }}</p>
        <ul class="tags">@foreach ($project->tags ?? [] as $t)<li>{{ $t }}</li>@endforeach</ul>
        @if ($project->url)<a class="btn" href="{{ $project->url }}" target="_blank" rel="noopener">Visit website @include('partials.icon', ['i' => 'up'])</a>@endif
    </section>

    @if ($shots->isNotEmpty())
        <section class="shots" data-shots>
            <figure>
                <div class="frame">
                    <div class="bar" aria-hidden="true"><i></i><i></i><i></i></div>
                    <img src="{{ media($shots[0]['image']) }}" width="1920" height="946" fetchpriority="high" alt="{{ $shots[0]['caption'] ?? $project->title }}">
                </div>
                <figcaption>{{ $shots[0]['caption'] ?? '' }}</figcaption>
            </figure>
            @if ($shots->count() > 1)
                <ul class="thumbs" role="list">
                    @foreach ($shots as $s)
                        <li><a href="{{ media($s['image']) }}" data-caption="{{ $s['caption'] ?? '' }}" @if ($loop->first) aria-current="true" @endif><img src="{{ media($s['image']) }}" width="140" height="69" loading="lazy" alt="{{ $s['caption'] ?? 'Screenshot '.$loop->iteration }}"></a></li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if ($features->isNotEmpty())
        <section class="proj-feat">
            <h2>Features</h2>
            <ul class="feats" role="list">
                @foreach ($features as $f)
                    <li><h3>{{ $f['title'] }}</h3>@if (! empty($f['text']))<p>{{ $f['text'] }}</p>@endif</li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="about proj-cta">
        <h2>{{ setting('contact.title') }}</h2>
        <a class="btn" href="{{ route('home') }}#contact">Tell us about your project @include('partials.icon', ['i' => 'arrow'])</a>
    </section>
@endsection
