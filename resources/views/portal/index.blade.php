<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if ($category)
                {{ $category->name }}
            @elseif ($tag)
                Tag: {{ $tag->name }}
            @else
                Najnovije vesti
            @endif
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Meni kategorija: klik filtrira istu listu (?kategorija=id) --}}
            <nav class="flex flex-wrap gap-2 px-4 sm:px-0">
                <a href="{{ route('home') }}" class="px-3 py-1 rounded-full text-sm {{ $category || $tag ? 'bg-white text-gray-700 hover:bg-gray-200' : 'bg-gray-800 text-white' }}">
                    Sve
                </a>
                @foreach ($categories as $item)
                    <a href="{{ route('home', ['kategorija' => $item->id]) }}" class="px-3 py-1 rounded-full text-sm {{ $category?->id === $item->id ? 'bg-gray-800 text-white' : 'bg-white text-gray-700 hover:bg-gray-200' }}">
                        {{ $item->name }}
                    </a>
                @endforeach
            </nav>

            {{-- Kartice: kategorija, datum, naslov i uvod --}}
            @forelse ($articles as $article)
                <article class="p-6 bg-white shadow sm:rounded-lg">
                    <div class="flex items-center gap-3 text-sm text-gray-500">
                        <a href="{{ route('home', ['kategorija' => $article->category_id]) }}" class="font-medium text-indigo-600 hover:underline">
                            {{ $article->category->name }}
                        </a>
                        <span>{{ $article->published_at?->format('d.m.Y. H:i') }}</span>
                    </div>
                    <h3 class="mt-2 text-lg font-semibold text-gray-900">
                        <a href="{{ route('portal.show', $article) }}" class="hover:underline">{{ $article->title }}</a>
                    </h3>
                    <p class="mt-2 text-gray-700">{{ $article->lead }}</p>
                </article>
            @empty
                <p class="p-6 bg-white shadow sm:rounded-lg text-gray-600">Nema objavljenih članaka</p>
            @endforelse

            <div class="px-4 sm:px-0">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
