@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Corbeille des Livres</h1>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>

    <div class="card">
        <div class="card-body">
            <ul class="list-group list-group-flush">
                @forelse ($books as $book)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $book->title }}</strong>
                            <small class="text-muted d-block">{{ $book->author->name }}</small>
                        </div>
                        <form action="{{ route('books.restore', $book->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Restaurer</button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item">La corbeille est vide.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
