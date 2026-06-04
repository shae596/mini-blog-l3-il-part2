@extends('dashboard')

@section('title', 'Utilisateurs - Dashboard')
@section('page_title', 'Utilisateurs')

@section('topbar_actions')
    <button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('open')">+ Nouvel utilisateur</button>
@endsection

@section('content')
    <div class="toolbar">
        <input type="search" class="search-input" placeholder="Rechercher un utilisateur...">
    </div>

    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">Tous les utilisateurs ({{ $users->count() }})</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Verifie</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="text-muted">{{ $user->id }}</td>
                        <td>
                            <div class="user-cell">
                                <div class="user-init" style="background:#2E86AB;color:#fff">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}</div>
                                {{ $user->name }}
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @if($user->email_verified_at)
                                <span class="verified">Verifie</span>
                            @else
                                <span class="text-muted">Non verifie</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->created_at?->format('d/m/Y') }}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-edit" onclick="openEdit('{{ addslashes($user->name) }}','{{ addslashes($user->email) }}')">Editer</button>
                                <button class="btn btn-danger">Suppr.</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Aucun utilisateur disponible.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="modal-overlay" id="createModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Nouvel utilisateur</div>
                <button class="modal-close" onclick="document.getElementById('createModal').classList.remove('open')">x</button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control" name="name" placeholder="Prenom Nom">
                <input type="email" class="form-control" name="email" placeholder="utilisateur@exemple.com">
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Modifier l'utilisateur</div>
                <button class="modal-close" onclick="document.getElementById('editModal').classList.remove('open')">x</button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control" id="edit-name">
                <input type="email" class="form-control" id="edit-email">
            </div>
        </div>
    </div>

    <script>
        function openEdit(name, email) {
            document.getElementById('edit-name').value = name;
            document.getElementById('edit-email').value = email;
            document.getElementById('editModal').classList.add('open');
        }
    </script>
@endsection
