@extends('app')

@section('title', 'Categories - Le Blog')

@section('content')
    <div class="page-header">
        <div class="page-tag">Explorer</div>
        <h1 class="page-title">Categories</h1>
        <p class="page-desc">Parcourez notre contenu organise en {{ $categories->count() }} thematiques distinctes.</p>
    </div>

    <div class="cats-hero">
        @forelse($categories as $category)
            <a href="{{ route('articles.index') }}" class="cat-hero-card" id="{{ $category->slug }}">
                <div class="ch-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                <div>
                    <div class="ch-name">{{ $category->name }}</div>
                    <div class="ch-count">{{ $category->posts_count }} articles</div>
                    <div class="ch-arrow">-></div>
                </div>
            </a>
        @empty
            <p>Aucune categorie disponible.</p>
        @endforelse
    </div>
@endsection
