@extends('layouts.app')

@section('content')
    {{-- En-tête de bienvenue --}}
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Bienvenue, {{ Auth::user()->name }} !</h1>
            <p class="col-md-8 fs-4">Gérez votre collection de livres et d'auteurs en toute simplicité.</p>
        </div>
    </div>

    {{-- Cartes de statistiques --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Livres dans la collection</h5>
                    <p class="display-4 fw-bold">{{ $bookCount }}</p>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">Ajouter un livre</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Auteurs répertoriés</h5>
                    <p class="display-4 fw-bold">{{ $authorCount }}</p>
                    <a href="{{ route('authors.create') }}" class="btn btn-secondary">Ajouter un auteur</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Colonnes des ajouts récents --}}
    <div class="row">
        {{-- Derniers livres --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Derniers livres ajoutés</h4>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($latestBooks as $book)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $book->title }}</strong>
                                <small class="text-muted d-block">{{ $book->author->name }}</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $book->publication_year }}</span>
                        </li>
                    @empty
                        <li class="list-group-item">Aucun livre n'a été ajouté récemment.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Derniers auteurs --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Derniers auteurs ajoutés</h4>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($latestAuthors as $author)
                        <li class="list-group-item">{{ $author->name }}</li>
                    @empty
                        <li class="list-group-item">Aucun auteur n'a été ajouté récemment.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
