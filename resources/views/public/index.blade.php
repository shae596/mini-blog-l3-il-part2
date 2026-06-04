@extends('app')

@section('title', 'Le Blog - Accueil')

@section('content')
    <section class="hero">
        <div>
            <p class="hero-tag">Bienvenue sur notre blog</p>
            <h1 class="hero-title">Des idees qui valent la peine d'etre lues</h1>
            <p class="hero-desc">Un espace de reflexion, d'exploration et de partage. Nous publions des articles soignes
                sur des sujets qui comptent vraiment.</p>
            <div class="hero-stats">
                <div>
                    <div class="stat-num">{{ $postsCount }}</div>
                    <div class="stat-label">Articles publies</div>
                </div>
                <div>
                    <div class="stat-num">{{ $categoriesCount }}</div>
                    <div class="stat-label">Categories</div>
                </div>
                <div>
                    <div class="stat-num">{{ $commentsCount }}</div>
                    <div class="stat-label">Commentaires</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            @forelse($articles as $article)
                <div class="stack-card">
                    <div class="card-label">{{ $article->category?->name ?? 'Sans categorie' }}</div>
                    <div class="card-title-sm">{{ $article->title }}</div>
                    <div class="card-excerpt-sm">{{ \Illuminate\Support\Str::limit($article->content, 80) }}</div>
                </div>
            @empty
                <div class="stack-card">
                    <div class="card-label">Aucun article</div>
                    <div class="card-title-sm">Les articles apparaitront ici.</div>
                    <div class="card-excerpt-sm">Ajoutez des donnees avec les seeders Laravel.</div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="section" style="padding-bottom:0">
        <div class="section-header">
            <h2 class="section-title">Categories</h2>
            <a href="{{ route('categories.index') }}" class="section-link">Voir toutes -></a>
        </div>
        <div class="categories-row">
            <a href="{{ route('articles.index') }}" class="cat-pill active">Tout</a>
            @foreach($categories as $category)
                <a href="{{ route('articles.index') }}" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Derniers articles</h2>
            <a href="{{ route('articles.index') }}" class="section-link">Voir tout -></a>
        </div>
        <div class="articles-grid">
            @forelse($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="article-card {{ $loop->first ? 'featured' : '' }}">
                    <div class="article-cat">{{ $article->category?->name ?? 'Sans categorie' }}{{ $loop->first ? ' &bull; A la une' : '' }}</div>
                    <h2 class="article-title">{{ $article->title }}</h2>
                    <p class="article-excerpt">{{ \Illuminate\Support\Str::limit($article->content, 220) }}</p>
                    <div class="article-meta">
                        <span>{{ $article->user?->name ?? 'Auteur inconnu' }}</span>
                        <span>{{ optional($article->published_at ?? $article->created_at)->format('d/m/Y') }}</span>
                        <span>{{ $article->comments_count }} commentaires</span>
                    </div>
                </a>
            @empty
                <p>Aucun article disponible.</p>
            @endforelse
        </div>
    </section>

    <div class="newsletter">
        <div>
            <h2 class="newsletter-title">Ne manquez aucun <em>article</em></h2>
            <p class="newsletter-sub">Inscrivez-vous et recevez nos meilleurs articles directement dans votre boite
                mail.</p>
        </div>
        <div>
            <div class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="votre@email.com">
                <button class="newsletter-btn">S'inscrire</button>
            </div>
            <p style="color:#5A4A38;font-size:0.72rem;margin-top:0.7rem">Pas de spam. Desabonnement en un clic.</p>
        </div>
    </div>
@endsection
