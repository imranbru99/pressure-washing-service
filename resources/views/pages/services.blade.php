@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jetcrest handles house soft wash, driveway and concrete cleaning, roof soft wash, fence and deck wash, fleet and dumpster pads, and HOA common-area routes across Greater Houston.</p>
        <div class="grid-3">
            @foreach([
                ['house-soft-wash','House Soft Wash','https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1600&q=80'],
                ['driveway-concrete','Driveway / Concrete','https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=80'],
                ['roof-soft-wash','Roof Soft Wash','https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1600&q=80'],
                ['fence-deck-wash','Fence & Deck Wash','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['fleet-pad-clean','Fleet / Pad Clean','https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80'],
                ['hoa-route','HOA Route','https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1600&q=80'],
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
