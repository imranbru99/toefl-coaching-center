@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scoretide offers TOEFL Coaching Intake, Score Track Programs, Speaking Practice Labs, Integrated Essay Review Desk, Coaching Desk & Registrar, and Continuing TOEFL Prep pathways across San Jose, Santa Clara, Sunnyvale, Palo Alto & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['toefl-coaching-intake','TOEFL Coaching Intake','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['score-track-programs','Score Track Programs','https://images.unsplash.com/photo-1516321498254-5e30c1c0b68e?auto=format&fit=crop&w=1600&q=80'],
                ['speaking-practice-labs','Speaking Practice Labs','https://images.unsplash.com/photo-1546412044-7ccd61174075?auto=format&fit=crop&w=1600&q=80'],
                ['integrated-essay-review-desk','Integrated Essay Review Desk','https://images.unsplash.com/photo-1503676262908-1c51fdaa9353?auto=format&fit=crop&w=1600&q=80'],
                ['coaching-desk-registrar','Coaching Desk & Registrar','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-toefl-prep','Continuing TOEFL Prep','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
