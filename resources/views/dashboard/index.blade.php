@extends('dashboard')

@section('title', 'Dashboard - Le Blog')
@section('page_title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Articles</div>
            <div class="stat-value">{{ $postsCount }}</div>
            <div class="stat-change up">Total en base</div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Commentaires</div>
            <div class="stat-value">{{ $commentsCount }}</div>
            <div class="stat-change">Tous les commentaires</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-label">Utilisateurs</div>
            <div class="stat-value">{{ $usersCount }}</div>
            <div class="stat-change up">Comptes inscrits</div>
        </div>
        <div class="stat-card yellow">
            <div class="stat-label">Categories</div>
            <div class="stat-value">{{ $categoriesCount }}</div>
            <div class="stat-change">Themes disponibles</div>
        </div>
    </div>

    <div class="dash-grid">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Articles recents</div>
                <a href="{{ route('dashboard.articles') }}" class="panel-action">Voir tout -></a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Categorie</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td class="truncate">{{ $article->title }}</td>
                            <td class="text-muted">{{ $article->category?->name ?? 'Sans categorie' }}</td>
                            <td>
                                @if($article->published_at)
                                    <span class="badge badge-published">Publie</span>
                                @else
                                    <span class="badge badge-draft">Brouillon</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ optional($article->published_at)->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Aucun article disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Activite recente</div>
            </div>
            <div class="activity-list">
                @forelse($articles->take(5) as $article)
                    <div class="activity-item">
                        <div class="activity-dot {{ $article->published_at ? 'green' : 'orange' }}"></div>
                        <div>
                            <div class="activity-text">
                                Article <strong>{{ \Illuminate\Support\Str::limit($article->title, 35) }}</strong>
                                par <strong>{{ $article->user?->name ?? 'Auteur inconnu' }}</strong>
                            </div>
                            <div class="activity-time">{{ $article->created_at?->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                @empty
                    <p>Aucune activite.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
