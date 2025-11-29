@extends('layouts.app')
@section('title', 'Restaurants')
@section('content')
<div class="container py-4">

    <h1 class="text-3xl font-bold mb-4">Liste des Restaurants</h1>

    @if($restaurant->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($restaurant as $restaurant)
                <div class="border rounded-lg shadow p-4 bg-white">
                    <h2 class="text-xl font-semibold mb-2">{{ $restaurant->name }}</h2>

                    <p class="text-gray-700">{{ $restaurant->description }}</p>
                    <p class="text-gray-900 font-bold mt-2">{{ $restaurant->address }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">Aucun restaurant trouvé.</p>
    @endif

</div>
@endsection
