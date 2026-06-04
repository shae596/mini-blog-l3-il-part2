@extends('dashboard')

@section('title', 'Commentaires - Dashboard')
@section('page_title', 'Commentaires')

@section('content')
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon">*</div>
            <div class="stat-info">
                <div class="stat-num">{{ $commentsCount }}</div>
                <div class="stat-lbl">Total</div>
            </div>
        </div>
    </div>

    <div class="toolbar">
        <input type="search" class="search-input" placeholder="Rechercher dans les commentaires...">
        <select class="filter">
            <option>Tous les articles</option>
            @foreach($articles as $article)
                <option>{{ \Illuminate\Support\Str::limit($article->title, 40) }}</option>
            @endforeach
        </select>
    </div>

    <div class="comments-list">
        @forelse($comments as $comment)
            <div class="comment-row approved">
                <div class="c-avatar" style="background:#2E86AB;color:#fff">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->user?->name ?? '??', 0, 2)) }}
                </div>
                <div>
                    <div class="c-meta">
                        <span class="c-author">{{ $comment->user?->name ?? 'Auteur inconnu' }}</span>
                        <span class="badge badge-approved">Publie</span>
                        <span class="c-date">{{ $comment->created_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="c-article">
                        Sur :
                        @if($comment->post)
                            <a href="{{ route('articles.show', $comment->post->slug) }}">{{ $comment->post->title }}</a>
                        @else
                            <span>Article supprime</span>
                        @endif
                    </div>
                    <div class="c-text" style="margin-top:0.5rem">{{ $comment->content }}</div>
                </div>
                <div class="c-actions">
                    <button class="btn btn-success" onclick="openView()">Voir</button>
                    <button class="btn btn-danger">Suppr.</button>
                </div>
            </div>
        @empty
            <p>Aucun commentaire disponible.</p>
        @endforelse
    </div>

    <div class="modal-overlay" id="viewModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Detail du commentaire</div>
                <button class="modal-close" onclick="document.getElementById('viewModal').classList.remove('open')">x</button>
            </div>
            <div class="modal-body">
                <p>Selectionnez un commentaire pour le consulter.</p>
            </div>
        </div>
    </div>

    <script>
        function openView() {
            document.getElementById('viewModal').classList.add('open');
        }
    </script>
@endsection
