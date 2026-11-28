@extends('layouts.app')

@section('title', 'Loomfresh Carpet Care')
@section('meta_description', 'Phoenix carpet cleaning with hot-water extraction, desert-dust protocols, and moisture notes — every room tracked from pre-spray to furniture return.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Loomfresh<br>Carpet Care</h1>
        <p>Phoenix carpet cleaning with hot-water extraction, desert-dust protocols, and moisture notes — every room tracked from pre-spray to furniture return.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a carpet clean</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View cleaning services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Loomfresh provides hot-water extraction, low-moisture encapsulation, pet odor treatment, upholstery cleaning, area-rug care, and commercial night routes across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['hot-water-extraction','Hot-Water Extraction','Rinse extraction with moisture logs.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['pet-odor-treatment','Pet Odor Treatment','Enzyme protocols for odor zones.','https://images.unsplash.com/photo-1584622781867-64310d512cd4?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-route','Commercial Route','Night routes for offices and multifamily.','https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Phoenix PMs call Loomfresh</h2>
        <p class="lede">Technicians who log soil level, chemistry, and dry times — not a vague \'deep clean\' sticker.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Desert dust protocols</h3>
                <p>Entry mats and soil load drive chemistry, not guesswork.</p>
            </div>
            <div class="panel">
                <h3>Pet & spot maps</h3>
                <p>Enzyme zones stored on the job so odors do not bounce back.</p>
            </div>
            <div class="panel">
                <h3>ERP-run routes</h3>
                <p>Recurring commercial cleans and invoices on one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Loomfresh ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Jobs this week</div>
                    <div class="metric"><strong>$52k</strong> Pipeline</div>
                    <div class="metric"><strong>24</strong> Route stops</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
