@php($many = $projects->count() >= 4)
<section id="projects">
    <h2>{{ setting('projects.title') }}</h2>
    @foreach ($many ? $projects->take(1) : $projects as $p)
        <article class="case">
            <div>
                <span class="num">{{ sprintf('%02d', $loop->iteration) }}</span>
                <h3>{{ $p->title }}</h3>
                <p class="meta">{{ $p->meta }}</p>
                <p>{{ $p->description }}</p>
                <ul class="tags">@foreach ($p->tags ?? [] as $t)<li>{{ $t }}</li>@endforeach</ul>
                <a class="btn ghost" href="{{ route('projects.show', $p->slug) }}">See project details @include('partials.icon', ['i' => 'arrow'])</a>
            </div>
            @if ($img = media($p->image))
                <figure class="frame">
                    <div class="bar" aria-hidden="true"><i></i><i></i><i></i></div>
                    <img src="{{ $img }}" width="1920" height="946" loading="lazy" alt="{{ $p->image_alt }}">
                </figure>
            @endif
        </article>
    @endforeach
    @if ($many)
        <div class="all" data-index>
            <div class="all-head"><h3>All projects</h3><span>{{ $projects->count() }} projects</span></div>
            <div class="all-body">
                <ul class="all-list" role="list">
                    @foreach ($projects->slice(1) as $p)
                        <li data-tags="{{ implode('|', $p->tags ?? []) }}">
                            <a href="{{ route('projects.show', $p->slug) }}" data-preview="peek-{{ $p->id }}" @class(['on' => $loop->first])>
                                <span class="n">{{ sprintf('%02d', $loop->iteration + 1) }}</span>
                                <strong>{{ $p->title }}</strong>
                                <span class="m">{{ $p->meta }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <aside class="peek-panel" aria-label="Project preview">
                    @foreach ($projects->slice(1) as $p)
                        <div class="peek" id="peek-{{ $p->id }}" @unless ($loop->first) hidden @endunless>
                            @if ($img = media($p->image))
                                <figure class="frame">
                                    <div class="bar" aria-hidden="true"><i></i><i></i><i></i></div>
                                    <img src="{{ $img }}" width="1920" height="946" loading="lazy" alt="{{ $p->image_alt }}">
                                </figure>
                            @endif
                            <p>{{ $p->description }}</p>
                            <ul class="tags">@foreach ($p->tags ?? [] as $t)<li>{{ $t }}</li>@endforeach</ul>
                            <a class="btn ghost" href="{{ route('projects.show', $p->slug) }}">See project details @include('partials.icon', ['i' => 'arrow'])</a>
                        </div>
                    @endforeach
                </aside>
            </div>
        </div>
    @endif
</section>
