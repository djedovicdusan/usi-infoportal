<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <article class="p-6 bg-white shadow sm:rounded-lg space-y-4">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500">
                    <a href="{{ route('home', ['kategorija' => $article->category_id]) }}" class="font-medium text-indigo-600 hover:underline">
                        {{ $article->category->name }}
                    </a>
                    <span>{{ $article->published_at?->format('d.m.Y. H:i') }}</span>
                    <span>Autor: {{ $article->author->name }}</span>
                    <span>Pregleda: {{ $article->views }}</span>
                    <span>Čitanje: {{ $article->readingTime() }} min</span>
                </div>

                <p class="text-lg font-medium text-gray-900">{{ $article->lead }}</p>

                <p class="text-gray-800 whitespace-pre-line">{{ $article->body }}</p>

                {{-- Klik na tag filtrira naslovnu (?tag=id) --}}
                @if ($article->tags->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('home', ['tag' => $tag->id]) }}" class="px-2 py-0.5 rounded bg-gray-100 text-sm text-gray-700 hover:bg-gray-200">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($article->source_url)
                    <p class="text-sm">
                        <a href="{{ $article->source_url }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">
                            Izvor: {{ parse_url($article->source_url, PHP_URL_HOST) }}
                        </a>
                    </p>
                @endif
            </article>

            {{-- UC3: odobreni komentari i forma za novi komentar --}}
            <section id="komentari" class="p-6 bg-white shadow sm:rounded-lg space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Komentari ({{ $comments->count() }})</h3>

                @forelse ($comments as $comment)
                    <div class="border-t border-gray-100 pt-3">
                        <p class="text-sm text-gray-500">{{ $comment->user->name }} · {{ $comment->created_at->format('d.m.Y. H:i') }}</p>
                        <p class="mt-1 text-gray-800">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-gray-600">Još nema komentara</p>
                @endforelse

                @auth
                    <form method="POST" action="{{ route('comments.store', $article) }}" class="border-t border-gray-100 pt-4 space-y-2">
                        @csrf
                        <x-input-label for="body" value="Vaš komentar" />
                        <textarea id="body" name="body" rows="3" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" />
                        <x-primary-button>Pošalji komentar</x-primary-button>
                    </form>
                @else
                    {{-- UC3, alternativni tok: gost umesto forme vidi poruku i link za prijavu --}}
                    <p class="border-t border-gray-100 pt-4 text-gray-700">
                        Prijavite se da biste komentarisali.
                        <a href="{{ route('comments.create', $article) }}" class="text-indigo-600 hover:underline">Prijava</a>
                    </p>
                @endauth
            </section>
        </div>
    </div>
</x-app-layout>
