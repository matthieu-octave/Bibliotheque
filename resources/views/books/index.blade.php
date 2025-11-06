@extends('layouts.app')

@section('content')
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des Livres</h1>
    <div>
        <a href="{{ route('books.trash') }}" class="btn btn-outline-secondary">Voir la corbeille</a>
        <a href="{{ route('books.create') }}" class="btn btn-primary">Ajouter un livre</a>
    </div>
</div>

<div class="mb-4">
    <form action="{{ route('books.index') }}" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Rechercher un livre par titre..."
                value="{{ $searchTerm ?? '' }}">
            <button class="btn btn-primary" type="submit">Rechercher</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Année de publication</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author->name }}</td>
                        <td>{{ $book->publication_year }}</td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary btn-sm">Modifier</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Aucun livre trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
