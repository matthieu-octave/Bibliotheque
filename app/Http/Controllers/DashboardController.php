<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupérer les statistiques
        $bookCount = Book::count();
        $authorCount = Author::count();

        // Récupérer les 5 derniers livres ajoutés
        $latestBooks = Book::with('author')->latest()->take(5)->get();

        // Récupérer les 5 derniers auteurs ajoutés
        $latestAuthors = Author::latest()->take(5)->get();

        // Passer toutes les données à la vue
        return view('dashboard', [
            'bookCount' => $bookCount,
            'authorCount' => $authorCount,
            'latestBooks' => $latestBooks,
            'latestAuthors' => $latestAuthors,
        ]);
    }
}

