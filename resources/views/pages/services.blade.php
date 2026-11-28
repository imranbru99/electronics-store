@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Voltline handles device sales, accessory bundles, repair intake, trade-in assessments, extended protection attach, and business bulk orders for Seattle customers.</p>
        <div class="grid-3">
            @foreach([
                ['device-sale','Device Sale','https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1600&q=80'],
                ['accessory-bundle','Accessory Bundle','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['repair-intake','Repair Intake','https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1600&q=80'],
                ['trade-in-assessment','Trade-In Assessment','https://images.unsplash.com/photo-1588508065123-287b28e013da?auto=format&fit=crop&w=1600&q=80'],
                ['protection-plan','Protection Plan','https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1600&q=80'],
                ['business-bulk-order','Business Bulk Order','https://images.unsplash.com/photo-1468495244123-6c6c332eeace?auto=format&fit=crop&w=1600&q=80'],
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
