@php $icons = ['code', 'layers', 'cursor', 'mobile', 'headset']; @endphp
<section id="services">
    <div class="svc-head">
        <h2>Our services</h2>
        <p>We design, build, and support digital products for businesses.</p>
    </div>
    <ol class="services" role="list">
        @foreach ($services as $s)
            <li @class(['feature' => $loop->first])>
                <div class="svc-top">
                    <span class="ico" aria-hidden="true">@include('partials.icon', ['i' => $icons[$loop->index % count($icons)]])</span>
                    <span class="cnt" aria-hidden="true">{{ sprintf('%02d / %02d', $loop->iteration, $loop->count) }}</span>
                    @if (! $loop->first && ($img = media($s->image)))<img @class(['pet', 'wide' => str_contains($s->image, 'scene')]) src="{{ $img }}" height="84" alt="" loading="lazy">@endif
                </div>
                @if ($loop->first)
                    <div class="mini" aria-hidden="true"><div class="win"><i></i><i></i><i></i><b></b><span class="l1"></span><span class="l2"></span><span class="l3"></span><em></em><u></u><u></u></div></div>
                @endif
                <h3>{{ $s->title }}</h3>
                <p>{{ $s->description }}</p>
            </li>
        @endforeach
    </ol>
</section>
