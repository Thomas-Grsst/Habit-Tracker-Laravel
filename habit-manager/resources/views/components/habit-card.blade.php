<div class="bg-gray-800 rounded-lg shadow-md p-4 mb-4">
    <div class="flex items-start space-x-4">
        {{-- Les boutons de logs à gauche --}}
        <div class="flex flex-col space-y-1 min-w-[100px] items-center">
            {{ $slot }}
        </div>

        {{-- Titre et description à droite --}}
        <div class="flex-1">
            <h2 class="text-xl font-semibold">{{ $habit->name }}</h2>
            @if($habit->description)
                <p class="text-gray-600 mt-1">{{ $habit->description }}</p>
            @endif
            <p class="text-sm text-gray-500 mt-2">Fréquence: {{ $habit->frequency }}</p>
            
            {{-- Actions d'édition/suppression --}}
            <div class="mt-3 flex space-x-2">
                <a href="{{ route('habits.edit', $habit) }}" class="text-green-500 hover:text-green-700">
                    Modifier
                </a>
                <form action="{{ route('habits.destroy', $habit) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Êtes-vous sûr ?')">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>