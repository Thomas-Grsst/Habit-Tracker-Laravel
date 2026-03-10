@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Ajouter une habitude</h1>

    <form action="{{ route('habits.store') }}" method="POST" class="max-w-md">
        @csrf
        <div class="mb-4">
            <label class="block font-bold mb-1">Nom</label>
            <input type="text" name="name" class="w-full border p-2 rounded text-black" required>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-1">Description</label>
            <textarea name="description" class="w-full border p-2 rounded text-black"></textarea>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-1">Fréquence</label>
            <select name="frequency" class="w-full border p-2 rounded text-black">
                <option value="daily">Tous les jours</option>
                <option value="weekly">Chaque semaine</option>
            </select>
        </div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Ajouter</button>
        <a href="{{ route('habits.index') }}" class="ml-2 text-white bg-red-500 px-4 py-2 rounded">Annuler</a>
    </form>
</div>
@endsection