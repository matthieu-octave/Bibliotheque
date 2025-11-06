<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author; // <-- Important : Importer le modèle Author
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Affiche la liste des livres.
     */
    public function index(Request $request)
    {
        // 1. On commence la requête de base
        $query = Book::with('author');

        // 2. Si un paramètre 'search' est présent dans l'URL...
        if ($request->has('search') && $request->input('search') != '') {
            $searchTerm = $request->input('search');
            // ... on ajoute une condition à la requête pour chercher dans le titre
            $query->where('title', 'like', "%{$searchTerm}%");
        }

        // 3. On exécute la requête finale et on récupère les livres
        $books = $query->latest()->get();

        // 4. On passe les livres et le terme de recherche à la vue
        return view('books.index', [
            'books' => $books,
            'searchTerm' => $request->input('search', '') // Renvoie le terme recherché à la vue
        ]);
    }

    /**
     * Affiche le formulaire de création d'un livre.
     */
    public function create()
    {
        $authors = Author::all(); // Récupère tous les auteurs pour le menu déroulant
        return view('books.create', ['authors' => $authors]);
    }

    /**
     * Enregistre un nouveau livre en base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'summary' => 'nullable|string',
            'author_id' => 'required|exists:authors,id', // Valide que l'auteur existe
        ]);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Livre ajouté avec succès !');
    }

    /**
     * Affiche le formulaire de modification d'un livre.
     */
    public function edit(Book $book)
    {
        $authors = Author::all(); // On a aussi besoin des auteurs ici
        return view('books.edit', ['book' => $book, 'authors' => $authors]);
    }

    /**
     * Met à jour un livre en base de données.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'summary' => 'nullable|string',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Livre mis à jour avec succès !');
    }

    /**
     * Supprime un livre de la base de données.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Livre supprimé avec succès !');
    }

    /**
     * Affiche la liste des livres supprimés (la corbeille).
     */
    public function trash()
    {
        // On utilise onlyTrashed() pour ne récupérer que les livres "soft-deleted"
        $books = Book::onlyTrashed()->with('author')->latest()->get();
        return view('books.trash', ['books' => $books]);
    }

    /**
     * Restaure un livre spécifique.
     */
    public function restore($id)
    {
        // On utilise withTrashed() pour être sûr de trouver le livre, même s'il est supprimé
        $book = Book::withTrashed()->findOrFail($id);
        $book->restore();

        return redirect()->route('books.trash')->with('success', 'Livre restauré avec succès !');
    }
}
