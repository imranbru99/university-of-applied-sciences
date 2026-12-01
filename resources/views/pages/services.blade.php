@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Uasforge offers Applied Sciences Admissions, Professional Tracks, Practicum Skills Labs, Accreditation Review Desk, Applied Sciences Registrar, and Continuing Professional Education pathways across Seattle, Bellevue, Redmond, Tacoma & Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['applied-sciences-admissions','Applied Sciences Admissions','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['professional-tracks','Professional Tracks','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['practicum-skills-labs','Practicum Skills Labs','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['accreditation-review-desk','Accreditation Review Desk','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['applied-sciences-registrar','Applied Sciences Registrar','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-professional-education','Continuing Professional Education','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
