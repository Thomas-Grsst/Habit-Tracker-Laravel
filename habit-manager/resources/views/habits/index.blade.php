@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Mes Habitudes</h1>

    <a href="{{ route('habits.create') }}" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">
        Ajouter une habitude
    </a>

    @foreach($habits as $habit)
        <x-habit-card :habit="$habit">
            @foreach($habit->logs as $log)
                <form action="{{ $log->status ? route('habit_logs.markUndone', $habit->id) : route('habit_logs.markDone', $habit->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-1 py-1 rounded border
                            {{ $log->status ? 'bg-green-500 text-gray-900' : 'bg-gray-600 text-gray-200 border-gray-500' }}
                            hover:brightness-110 transition">
                        {{ ' ' }}
                    </button>
                </form>
            @endforeach
        </x-habit-card>
    @endforeach
</div>
@endsection