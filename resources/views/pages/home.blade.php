@extends('layouts.app')

@section('title', 'Voltline Gadgets')
@section('meta_description', 'Seattle phones, laptops, and audio with serial notes on every ticket — so repairs, trade-ins, and warranties stay traceable when the counter is packed.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Voltline<br>Gadgets</h1>
        <p>Seattle phones, laptops, and audio with serial notes on every ticket — so repairs, trade-ins, and warranties stay traceable when the counter is packed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a repair intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse store services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Voltline handles device sales, accessory bundles, repair intake, trade-in assessments, extended protection attach, and business bulk orders for Seattle customers.</p>
        <div class="grid-3">
            @foreach([
                ['device-sale','Device Sale','Serials captured at checkout.','https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1600&q=80'],
                ['repair-intake','Repair Intake','Bench slots matched to capacity.','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['trade-in-assessment','Trade-In Assessment','Credits with condition notes saved.','https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle shops Voltline</h2>
        <p class="lede">Electronics retail that treats serials, trade-ins, and bench queues as systems — not lost sticky notes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Serial memory</h3>
                <p>Device IDs stay on the order for warranty and repair.</p>
            </div>
            <div class="panel">
                <h3>Bench queue honesty</h3>
                <p>Repair intake slots match real technician capacity.</p>
            </div>
            <div class="panel">
                <h3>Trade-in clarity</h3>
                <p>Assessment notes and credits live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Voltline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>312</strong> Active SKUs</div>
                    <div class="metric"><strong>$140k</strong> Month sales</div>
                    <div class="metric"><strong>27</strong> Bench jobs</div>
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
