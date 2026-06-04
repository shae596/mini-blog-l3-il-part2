@extends('app')

@section('title', 'A propos - Le Blog')

@section('content')
    <div class="about-hero">
        <div class="hero-left">
            <div class="page-tag">Notre histoire</div>
            <h1 class="page-title">Un blog fait avec <em>soin</em></h1>
            <p class="page-intro">Depuis notre creation, nous publions des textes qui demandent du temps, de la
                curiosite et une attention profonde au monde qui nous entoure.</p>
            <div class="hero-stats">
                <div>
                    <div class="stat-num">{{ $postsCount }}</div>
                    <div class="stat-label">Articles</div>
                </div>
                <div>
                    <div class="stat-num">{{ $usersCount }}</div>
                    <div class="stat-label">Utilisateurs</div>
                </div>
                <div>
                    <div class="stat-num">{{ $commentsCount }}</div>
                    <div class="stat-label">Commentaires</div>
                </div>
                <div>
                    <div class="stat-num">{{ $categoriesCount }}</div>
                    <div class="stat-label">Categories</div>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <div class="manifesto-block">
                <div class="manifesto-text">Nous croyons que chaque idee merite d'etre exploree pleinement, sans
                    raccourcis, sans sensationnalisme.</div>
                <div class="manifesto-sub">- La redaction du Blog</div>
            </div>
        </div>
    </div>

    <div class="mission-section">
        <div>
            <h2 class="section-heading">Notre mission</h2>
        </div>
        <div class="mission-content">
            <p>Le Blog est ne d'une conviction simple : il reste un espace pour la pensee longue, pour les textes qui
                prennent le temps d'explorer, de nuancer et de partager.</p>
            <p>Notre equipe est composee d'auteurs aux profils varies qui partagent une meme exigence de clarte et une
                meme curiosite.</p>
        </div>
    </div>

    <div class="team-section">
        <div class="team-header">
            <h2 class="team-title">L'equipe</h2>
            <span class="team-count">{{ $users->count() }} utilisateurs</span>
        </div>

        @if($users->isNotEmpty())
            <div class="team-grid">
                @foreach($users as $user)
                    <div class="team-card">
                        <div class="team-avatar" style="background:#2E86AB">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}</div>
                        <div class="team-name">{{ $user->name }}</div>
                        <div class="team-role">{{ $user->email }}</div>
                        <div class="team-articles">{{ $user->posts_count }} articles publies</div>
                    </div>
                @endforeach
            </div>
        @else
            <p>Aucun utilisateur disponible.</p>
        @endif
    </div>
@endsection
