@extends('layouts.app')

@section('content')
{{-- Affichage du message de succès --}}
@if (session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

{{-- En-tête de la page --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des Auteurs</h1>
    <a href="{{ route('authors.create') }}" class="btn btn-primary">Ajouter un auteur</a>
</div>

{{-- Tableau des auteurs --}}
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($authors as $author)
                        <tr>
                            <td>{{ $author->name }}</td>
                            <td>
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-secondary btn-sm">Modifier</a>
                                    <form action="{{ route('authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet auteur ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">Aucun auteur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection
