@extends('layouts.app')

@section('title', 'Jetcrest Pressure Wash')
@section('meta_description', 'Houston soft wash and pressure cleaning for homes and light commercial — surface maps, PSI notes, and ERP-tracked chemistry from driveway to roof rinse.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Jetcrest<br>Pressure Wash</h1>
        <p>Houston soft wash and pressure cleaning for homes and light commercial — surface maps, PSI notes, and ERP-tracked chemistry from driveway to roof rinse.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a wash estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View wash services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jetcrest handles house soft wash, driveway and concrete cleaning, roof soft wash, fence and deck wash, fleet and dumpster pads, and HOA common-area routes across Greater Houston.</p>
        <div class="grid-3">
            @foreach([
                ['house-soft-wash','House Soft Wash','Low-pressure soft wash for siding.','https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1600&q=80'],
                ['driveway-concrete','Driveway / Concrete','Oil-aware concrete cleaning.','https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=80'],
                ['roof-soft-wash','Roof Soft Wash','Algae treatment without granule damage.','https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Houston homeowners pick Jetcrest</h2>
        <p class="lede">Crews who match PSI and soft-wash chemistry to the surface — so paint and mortar survive Gulf humidity seasons.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Surface maps</h3>
                <p>Siding, brick, and concrete get different methods on the job card.</p>
            </div>
            <div class="panel">
                <h3>Soft-wash first</h3>
                <p>Painted and delicate surfaces get chemistry before brute PSI.</p>
            </div>
            <div class="panel">
                <h3>ERP-run routes</h3>
                <p>Recurring HOA and commercial rinses stay scheduled and invoiced.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Jetcrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Jobs this week</div>
                    <div class="metric"><strong>$62k</strong> Pipeline</div>
                    <div class="metric"><strong>19</strong> HOA sites</div>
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
