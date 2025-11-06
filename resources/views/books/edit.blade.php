@extends('layouts.app')

@section('content')
    <h2>Modifier le livre : {{ $book->title }}</h2>
    <hr>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('books.update', $book) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Titre</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $book->title) }}">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="author_id" class="form-label">Auteur</label>
                    <select class="form-select @error('author_id') is-invalid @enderror" id="author_id" name="author_id">
                        <option value="">Sélectionnez un auteur</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="publication_year" class="form-label">Année de publication</label>
                    <input type="number" class="form-control @error('publication_year') is-invalid @enderror" id="publication_year" name="publication_year" value="{{ old('publication_year', $book->publication_year) }}">
                    @error('publication_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="summary" class="form-label">Résumé (Optionnel)</label>
                    <textarea class="form-control" id="summary" name="summary" rows="5">{{ old('summary', $book->summary) }}</textarea>
                </div>

                <a href="{{ route('books.index') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
@endsection
