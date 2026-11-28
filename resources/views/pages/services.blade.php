@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Loomfresh provides hot-water extraction, low-moisture encapsulation, pet odor treatment, upholstery cleaning, area-rug care, and commercial night routes across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['hot-water-extraction','Hot-Water Extraction','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['low-moisture-encapsulation','Low-Moisture Encapsulation','https://images.unsplash.com/photo-1584622781867-64310d512cd4?auto=format&fit=crop&w=1600&q=80'],
                ['pet-odor-treatment','Pet Odor Treatment','https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1600&q=80'],
                ['upholstery-clean','Upholstery Clean','https://images.unsplash.com/photo-1600121848594-d8644e57abab?auto=format&fit=crop&w=1600&q=80'],
                ['area-rug-care','Area Rug Care','https://images.unsplash.com/photo-1616137466211-f939a420be84?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-route','Commercial Route','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80'],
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
