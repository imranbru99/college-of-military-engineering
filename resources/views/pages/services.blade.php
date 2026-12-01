@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cmeharbor offers Combat Engineering Skills Diagnostic, Field Engineering Coaching, Engineering Standards Review Block, Dapodi Lab Studio, Graduate Field Engineering Cohort, and Chief Instructor Progress Review across Pune, Dapodi, Pimpri, Hinjawadi & Pune Metro.</p>
        <div class="grid-3">
            @foreach([
                ['combat-engineering-skills-diagnostic','Combat Engineering Skills Diagnostic','https://images.unsplash.com/photo-1544551763-77f43693d310?auto=format&fit=crop&w=1600&q=80'],
                ['field-engineering-coaching','Field Engineering Coaching','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['engineering-standards-review-block','Engineering Standards Review Block','https://images.unsplash.com/photo-1559827260-4313c8078892?auto=format&fit=crop&w=1600&q=80'],
                ['dapodi-lab-studio','Dapodi Lab Studio','https://images.unsplash.com/photo-1540206390-9481c89a1f8f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-field-engineering-cohort','Graduate Field Engineering Cohort','https://images.unsplash.com/photo-1493240634651-382db7e4564e?auto=format&fit=crop&w=1600&q=80'],
                ['chief-instructor-progress-review','Chief Instructor Progress Review','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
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
