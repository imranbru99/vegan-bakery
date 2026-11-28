@extends('layouts.app')

@section('title', 'Bloomcrumb Bakery')
@section('meta_description', 'Vegan croissants, cookies, and celebration cakes for Seattle — plant-based recipes, allergen notes, and cafe trays tracked from proof to pickup.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bloomcrumb<br>Bakery</h1>
        <p>Vegan croissants, cookies, and celebration cakes for Seattle — plant-based recipes, allergen notes, and cafe trays tracked from proof to pickup.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order plant-based</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View vegan menu</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomcrumb bakes vegan croissants, cookies, celebration cakes, cinnamon rolls, cafe wholesale trays, and subscription sweet boxes across Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['vegan-croissant','Croissants','Plant-based laminated mornings.','https://images.unsplash.com/photo-1517433367423-c1e6922f2547?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-cake','Celebration Cakes','Custom vegan frosting and pickup.','https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-wholesale','Cafe Trays','Morning wholesale for Seattle cafes.','https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle picks Bloomcrumb</h2>
        <p class="lede">A Capitol Hill bakery that keeps dairy and eggs out of the recipes — and delivery windows on the calendar.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Truly plant-based</h3>
                <p>No butter, eggs, or dairy — labels stay clear for guests who need them.</p>
            </div>
            <div class="panel">
                <h3>Cafe tray rhythm</h3>
                <p>Wholesale pastries stage for morning loads with lot notes.</p>
            </div>
            <div class="panel">
                <h3>ERP kitchen board</h3>
                <p>Batches, inventory, and cake consults live in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bloomcrumb ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>21</strong> Open orders</div>
                    <div class="metric"><strong>$73k</strong> Pipeline</div>
                    <div class="metric"><strong>56</strong> Tray batches</div>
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
