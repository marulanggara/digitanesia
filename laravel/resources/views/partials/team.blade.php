<section id="team">
    <h2>Our team</h2>
    <ul class="people" role="list">
        @foreach ($team as $m)
            <li>
                @if ($img = media($m->photo))<img src="{{ $img }}" alt="{{ $m->name }}" loading="lazy">@endif
                <strong>{{ $m->name }}</strong><small>{{ $m->position }}</small>
            </li>
        @endforeach
    </ul>
</section>
