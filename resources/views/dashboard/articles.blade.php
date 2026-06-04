@extends('dashboard')

@section('title', 'Articles - Dashboard')
@section('page_title', 'Articles')

@section('topbar_actions')
    <button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('open')">+ Nouvel article</button>
@endsection

@section('content')
    <div class="toolbar">
        <input type="search" class="search-input" placeholder="Rechercher un article...">
        <select class="filter">
            <option>Toutes les categories</option>
            @foreach($categories as $category)
                <option>{{ $category->name }}</option>
            @endforeach
        </select>
        <select class="filter">
            <option>Tous les statuts</option>
            <option>Publie</option>
            <option>Brouillon</option>
        </select>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Categorie</th>
                    <th>Auteur</th>
                    <th>Statut</th>
                    <th>Publie le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                    <tr>
                        <td class="text-muted">{{ $article->id }}</td>
                        <td class="truncate">{{ $article->title }}</td>
                        <td class="text-muted">{{ $article->category?->name ?? 'Sans categorie' }}</td>
                        <td class="text-muted">{{ $article->user?->name ?? 'Auteur inconnu' }}</td>
                        <td>
                            @if($article->published_at)
                                <span class="badge badge-published">Publie</span>
                            @else
                                <span class="badge badge-draft">Brouillon</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ optional($article->published_at)->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-edit" onclick="openEdit()">Editer</button>
                                <button class="btn btn-danger">Suppr.</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Aucun article disponible.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="modal-overlay" id="createModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Nouvel article</div>
                <button class="modal-close" onclick="document.getElementById('createModal').classList.remove('open')">x</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Titre <span class="required">*</span></label>
                    <input type="text" class="form-control" name="title" placeholder="Titre de l'article" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Categorie <span class="required">*</span></label>
                        <select class="form-control" name="category_id" required>
                            <option value="">Choisir</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Auteur <span class="required">*</span></label>
                        <select class="form-control" name="user_id" required>
                            <option value="">Choisir</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Modifier l'article</div>
                <button class="modal-close" onclick="document.getElementById('editModal').classList.remove('open')">x</button>
            </div>
            <div class="modal-body">
                <p>Formulaire d'edition.</p>
            </div>
        </div>
    </div>

    <script>
        function openEdit() {
            document.getElementById('editModal').classList.add('open');
        }
    </script>
@endsection
