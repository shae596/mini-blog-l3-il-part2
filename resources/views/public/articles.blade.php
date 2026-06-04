@extends('app')

@section('title', 'Articles - Le Blog')

@section('content')
    <div class="page-header">
        <div class="page-tag">Blog</div>
        <h1 class="page-title">Tous les articles</h1>
        <p class="page-count">{{ $postsCount }} articles publies dans {{ $categoriesCount }} categories</p>
    </div>

    <div class="filters-bar">
        <div class="search-wrap">
            <input type="search" placeholder="Rechercher un article...">
        </div>
        <div class="filter-cats">
            <a href="{{ route('articles.index') }}" class="cat-pill active">Tout</a>
            @foreach($categories as $category)
                <a href="{{ route('articles.index') }}" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
        <select class="sort-select">
            <option>Plus recents</option>
            <option>Plus anciens</option>
            <option>Plus commentes</option>
        </select>
    </div>

    <div class="main-layout">
        <div class="articles-col">
            <div class="articles-list">
                @forelse($articles as $article)
                    <a href="{{ route('articles.show', $article->slug) }}" class="article-item">
                        <div>
                            <div class="ai-cat">{{ $article->category?->name ?? 'Sans categorie' }}</div>
                            <div class="ai-title">{{ $article->title }}</div>
                            <div class="ai-excerpt">{{ \Illuminate\Support\Str::limit($article->content, 180) }}</div>
                            <div class="ai-meta">
                                <span>{{ $article->user?->name ?? 'Auteur inconnu' }}</span>
                                <span>{{ optional($article->published_at ?? $article->created_at)->format('d/m/Y') }}</span>
                                <span>{{ $article->comments_count }} commentaires</span>
                            </div>
                        </div>
                        <div class="ai-thumb c{{ ($loop->iteration % 5) + 1 }}">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($article->title, 0, 1)) }}</div>
                    </a>
                @empty
                    <p>Aucun article disponible.</p>
                @endforelse
            </div>
        </div>

        <aside class="sidebar-col">
            <div class="sidebar-block">
                <div class="sidebar-label">Categories</div>
                @forelse($categories as $category)
                    <a href="{{ route('articles.index') }}" class="cat-item">
                        {{ $category->name }} <span class="cat-count">{{ $category->posts_count }} articles</span>
                    </a>
                @empty
                    <p>Aucune categorie.</p>
                @endforelse
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Articles populaires</div>
                @forelse($popularArticles as $popularArticle)
                    <a href="{{ route('articles.show', $popularArticle->slug) }}" class="popular-item">
                        <div class="pop-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <div>
                            <div class="pop-title">{{ $popularArticle->title }}</div>
                            <div class="pop-cat">{{ $popularArticle->category?->name ?? 'Sans categorie' }}</div>
                        </div>
                    </a>
                @empty
                    <p>Aucun article populaire.</p>
                @endforelse
            </div>
        </aside>
    </div>
@endsection
