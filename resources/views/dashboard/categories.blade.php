@extends('dashboard')

@section('title', 'Categories - Dashboard')
@section('page_title', 'Categories')

@section('content')
    <div class="grid-layout">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Toutes les categories ({{ $categories->count() }})</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Articles</th>
                        <th>Creee le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="text-muted">{{ $category->id }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td class="text-muted">{{ $category->slug }}</td>
                            <td><span class="cat-count">{{ $category->posts_count }} articles</span></td>
                            <td class="text-muted">{{ $category->created_at?->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions">
                                    <button class="btn btn-edit" onclick="openEditCat('{{ addslashes($category->name) }}','{{ addslashes($category->slug) }}')">Editer</button>
                                    <button class="btn btn-danger">Suppr.</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Aucune categorie disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Nouvelle categorie</div>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label class="form-label">Nom <span class="required">*</span></label>
                    <input type="text" class="form-control" name="name" placeholder="Nom de la categorie" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" class="form-control" name="slug" placeholder="slug-de-la-categorie">
                </div>
                <button class="btn btn-primary" style="width:100%;margin-top:0.5rem">Creer la categorie</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Modifier la categorie</div>
                <button class="modal-close" onclick="document.getElementById('editModal').classList.remove('open')">x</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nom <span class="required">*</span></label>
                    <input type="text" class="form-control" id="edit-name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Slug</label>
                    <input type="text" class="form-control" id="edit-slug">
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditCat(name, slug) {
            document.getElementById('edit-name').value = name;
            document.getElementById('edit-slug').value = slug;
            document.getElementById('editModal').classList.add('open');
        }
    </script>
@endsection
