@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3 text-center">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Ma Bibliothèque Personnelle</h1>
        <p class="fs-4">
            Votre espace en ligne pour cataloguer, organiser et redécouvrir votre collection de livres et d'auteurs.
        </p>
        <hr class="my-4">
        <p>
            Connectez-vous pour gérer votre bibliothèque ou créez un compte pour commencer.
        </p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 gap-3">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4">S'inscrire</a>
        </div>
    </div>
</div>
@endsection
