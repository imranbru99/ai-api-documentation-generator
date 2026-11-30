@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">AiCloud Pilot centers on AI API Documentation Generator: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['ai-api-documentation-generator-workspace','AI API Documentation Generator Workspace','https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1200&q=80'],
                ['ai-api-documentation-generator-batch','Batch Queue','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80'],
                ['ai-api-documentation-generator-presets','Presets Library','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80'],
                ['ai-api-documentation-generator-export','Export Center','https://images.unsplash.com/photo-1432888498266-38ffec0f36d5?auto=format&fit=crop&w=1600&q=80'],
                ['ai-api-documentation-generator-analytics','Usage Analytics','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1400&q=80'],
                ['ai-api-documentation-generator-support','Guided Support','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1400&q=80'],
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
