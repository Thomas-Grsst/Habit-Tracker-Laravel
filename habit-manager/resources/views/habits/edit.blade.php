@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Modifier l'habitude</h1>

    <form action="{{ route('habits.update', $habit->id) }}" method="POST" class="max-w-md">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block font-bold mb-1">Nom</label>
            <input type="text" name="name" class="w-full border p-2 rounded" value="{{ $habit->name }}" required>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-1">Description</label>
            <textarea name="description" class="w-full border p-2 rounded">{{ $habit->description }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-1">Fréquence</label>
            <select name="frequency" class="w-full border p-2 rounded">
                <option value="daily" {{ $habit->frequency == 'daily' ? 'selected' : '' }}>Tous les jours</option>
                <option value="weekly" {{ $habit->frequency == 'weekly' ? 'selected' : '' }}>Chaque semaine</option>
            </select>
        </div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Mettre à jour</button>
        <a href="{{ route('habits.index') }}" class="ml-2 text-gray-600">Annuler</a>
    </form>
</div>
@endsection