@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Everlearn offers CE Program Admissions, Professional Certificate Tracks, Evening Module Labs, Credential Review Desk, Classroom & Registrar, and Stackable Micro-Credentials pathways across Sacramento, Davis, Elk Grove, Roseville & Greater Sacramento.</p>
        <div class="grid-3">
            @foreach([
                ['ce-program-admissions','CE Program Admissions','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['professional-certificate-tracks','Professional Certificate Tracks','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['evening-module-labs','Evening Module Labs','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['credential-review-desk','Credential Review Desk','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['classroom-registrar','Classroom & Registrar','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['stackable-micro-credentials','Stackable Micro-Credentials','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
