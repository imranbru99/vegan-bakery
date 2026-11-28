@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomcrumb bakes vegan croissants, cookies, celebration cakes, cinnamon rolls, cafe wholesale trays, and subscription sweet boxes across Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['vegan-croissant','Vegan Croissants','https://images.unsplash.com/photo-1517433367423-c1e6922f2547?auto=format&fit=crop&w=1600&q=80'],
                ['cookie-box','Cookie Box','https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-cake','Celebration Cake','https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=1600&q=80'],
                ['cinnamon-roll','Cinnamon Rolls','https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-wholesale','Cafe Wholesale Trays','https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1600&q=80'],
                ['sweet-box-sub','Sweet Box Subscription','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80'],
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
