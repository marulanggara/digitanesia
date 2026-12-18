<section class="reach" id="contact">
    <div class="contact-side">
        <div>
            <span class="mono">Contact us</span>
            <h2>{{ setting('contact.title') }}</h2>
            <p>{{ setting('contact.lead') }}</p>
        </div>
        @if ($steps = setting('contact.steps'))
            <div>
                <span class="mono">What happens next</span>
                <ol class="next" role="list">
                    @foreach ($steps as $s)
                        <li><span aria-hidden="true">{{ $loop->iteration }}</span><div><strong>{{ $s['title'] }}</strong><span>{{ $s['text'] ?? '' }}</span></div></li>
                    @endforeach
                </ol>
            </div>
        @endif
        <ul class="reach-links" role="list">
            @if ($v = setting('contact.email'))<li><span class="ico" aria-hidden="true">@include('partials.icon', ['i' => 'mail'])</span><div><small>Email</small><a href="mailto:{{ $v }}">{{ $v }}</a></div></li>@endif
            @if ($v = setting('contact.phone'))<li><span class="ico" aria-hidden="true">@include('partials.icon', ['i' => 'call'])</span><div><small>Phone</small><a href="tel:{{ preg_replace('/[^\d+]/', '', $v) }}">{{ $v }}</a></div></li>@endif
        </ul>
    </div>
    <form class="contact-form" method="POST" action="{{ route('contact') }}">
        @csrf
        <h3>{{ setting('contact.heading') }}</h3>
        <p>{{ setting('contact.intro') }}</p>
        @if (session('sent'))<div class="alert" role="status">Thank you! Your message has been sent. We'll get back to you soon.</div>@endif
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="fields">
            @foreach ([
                'name' => ['Full name', true, 'Your full name', 'text', 'name'],
                'email' => ['Email', true, 'name@company.com', 'email', 'email'],
                'company_name' => ['Company', false, 'Your company', 'text', 'organization'],
                'phone' => ['Phone / WhatsApp', false, '+62 ...', 'tel', 'tel'],
            ] as $name => [$label, $req, $ph, $type, $auto])
                <label><span>{{ $label }} @unless ($req)<em>(optional)</em>@endunless</span>
                    <input name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $auto }}" placeholder="{{ $ph }}" value="{{ old($name) }}" @required($req) @error($name) aria-invalid="true" @enderror>
                    @error($name)<small class="err">{{ $message }}</small>@enderror
                </label>
            @endforeach
            <fieldset class="full">
                <legend>Timeline <em>(optional)</em></legend>
                <div class="chips">
                    @foreach (App\Models\ContactMessage::TIMELINES as $o)
                        <label><input type="radio" name="timeline" value="{{ $o }}" @checked(old('timeline') === $o)><span>{{ $o }}</span></label>
                    @endforeach
                </div>
                @error('timeline')<small class="err">{{ $message }}</small>@enderror
            </fieldset>
            <label class="full"><span>Message</span>
                <textarea name="message" rows="4" placeholder="What are you building, who will use it, and is there a deadline? Links to references help too." required @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                @error('message')<small class="err">{{ $message }}</small>@enderror
            </label>
        </div>
        <div class="form-foot">
            <button class="btn dark" type="submit">Send message @include('partials.icon', ['i' => 'up'])</button>
            @if ($v = setting('contact.note'))<span class="note">{{ $v }}</span>@endif
        </div>
    </form>
</section>
