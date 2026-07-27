<a href="{{ route('games.show', $slug) }}">
    <div class="bg-white to-pink-500 text-black rounded-lg shadow hover:shadow-lg overflow-hidden">
        <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-40 object-cover">
        <div class="p-4">
            <h3 class="text-lg font-semibold">{{ $title }}</h3>
            <p class="mt-2 text-grey-200">{{ $description }}</p>
        </div>
    </div>
</a>