@extends('layouts.app')
@section('title', 'Accueil')
@section('content')
<div class="container">
    <h1>Bienvenue sur la page d'accueil</h1>
    <p>Ici vous pouvez voir un aperçu du projet.</p>
    <div class="row">
        @foreach($restaurant as $restaurant)
            <div class="col-md-3">
                <div class="card mb-3">
                    <img src="{{ asset('storage/'.$restaurant->image) }}" class="card-img-top" alt="{{ $restaurant->name }}">
                    <div class="card-body">
                        <h5>{{ $restaurant->name }}</h5>
                        <a href="{{ route('restaurants.show', $restaurant->id) }}" class="btn btn-primary">Voir</a>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div>


