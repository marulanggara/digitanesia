<section id="testimonials">
    <h2>What our clients say</h2>
    <div class="people">
        @foreach ($testimonials as $t)
            <figure>
                <blockquote>“{{ $t->quote }}”</blockquote>
                <figcaption>
                    @if ($img = media($t->photo))<img src="{{ $img }}" alt="" loading="lazy">@endif
                    <strong>{{ $t->name }}</strong>{{ $t->position }}
                </figcaption>
            </figure>
        @endforeach
    </div>
</section>
