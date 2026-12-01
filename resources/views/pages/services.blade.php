@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kingsaudwell offers Desert Campus Skills Diagnostic, Engineering Methods Coaching, Scholarly Review Block, Oasis Lab Studio, Graduate Engineering Cohort, and PI Progress Review across Riyadh, Diriyah, Al Olaya, King Fahd District & Central Riyadh.</p>
        <div class="grid-3">
            @foreach([
                ['desert-campus-skills-diagnostic','Desert Campus Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['engineering-methods-coaching','Engineering Methods Coaching','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['scholarly-review-block','Scholarly Review Block','https://images.unsplash.com/photo-1582719478250-29e1fe6b5f33?auto=format&fit=crop&w=1600&q=80'],
                ['oasis-lab-studio','Oasis Lab Studio','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-engineering-cohort','Graduate Engineering Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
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
