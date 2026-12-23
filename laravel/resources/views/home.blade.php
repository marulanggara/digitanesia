@extends('layouts.app')

@section('content')
    @include('partials.hero')
    @include('partials.about')
    @includeWhen($services->isNotEmpty(), 'partials.services')
    @includeWhen($projects->isNotEmpty(), 'partials.projects')
    {{-- Tech stack disembunyikan sementara: aktifkan lagi dengan @includeWhen(setting('tech.groups'), 'partials.tech-stack') --}}
    @includeWhen($testimonials->isNotEmpty(), 'partials.testimonials')
    @includeWhen($team->isNotEmpty(), 'partials.team')
    @include('partials.contact')
@endsection
