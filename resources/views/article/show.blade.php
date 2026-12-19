<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $article->title }}
            </h2>
            <x-article-status :status="$article->status" />
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Dugmad zavise od uloge i statusa: Gate pravila i dijagram stanja --}}
            <div class="flex flex-wrap items-center gap-3 px-4 sm:px-0">
                @can('submit-article', $article)
                    <form method="POST" action="{{ route('articles.submit', $article) }}">
                        @csrf
                        @method('PATCH')
                        <x-primary-button>Pošalji na pregled</x-primary-button>
                    </form>
                @endcan

                {{-- UC2, korak 4: urednik vidi Objavi, Vrati na doradu i Izmeni --}}
                @if ($article->status === 'in_review')
                    @can('publish-articles')
                        <form method="POST" action="{{ route('articles.publish', $article) }}">
                            @csrf
                            @method('PATCH')
                            <x-primary-button>Objavi</x-primary-button>
                        </form>
                        <form method="POST" action="{{ route('articles.return', $article) }}">
                            @csrf
                            @method('PATCH')
                            <x-secondary-button type="submit">Vrati na doradu</x-secondary-button>
                        </form>
                    @endcan
                @endif

                {{-- Objavljen clanak: urednik ga arhivira, a autor i urednik ga otvaraju na portalu --}}
                @if ($article->status === 'published')
                    @can('publish-articles')
                        <form method="POST" action="{{ route('articles.archive', $article) }}">
                            @csrf
                            @method('PATCH')
                            <x-secondary-button type="submit">Arhiviraj</x-secondary-button>
                        </form>
                    @endcan
                    <a href="{{ route('portal.show', $article) }}" class="text-sm text-indigo-600 hover:underline">Pogledaj na portalu</a>
                @endif

                @can('update-article', $article)
                    <a href="{{ route('articles.edit', $article) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                        Izmeni
                    </a>
                @endcan

                @can('delete-article', $article)
                    <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Da li sigurno želite da obrišete članak?')">
                        @csrf
                        @method('DELETE')
                        <x-danger-button>Obriši</x-danger-button>
                    </form>
                @endcan
            </div>

            <article class="p-6 bg-white shadow sm:rounded-lg space-y-4">
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-500">
                    <span>Kategorija: {{ $article->category->name }}</span>
                    <span>Autor: {{ $article->author->name }}</span>
                    <span>Izmenjen: {{ $article->updated_at->format('d.m.Y. H:i') }}</span>
                    @if ($article->published_at)
                        <span>Objavio: {{ $article->editor?->name }}, {{ $article->published_at->format('d.m.Y. H:i') }}</span>
                    @endif
                </div>

                <p class="text-lg font-medium text-gray-900">{{ $article->lead }}</p>

                <p class="text-gray-800 whitespace-pre-line">{{ $article->body }}</p>

                @if ($article->tags->isNotEmpty())
                    <p class="text-sm text-gray-600">Tagovi: {{ $article->tags->pluck('name')->join(', ') }}</p>
                @endif

                @if ($article->source_url)
                    <p class="text-sm">
                        <a href="{{ $article->source_url }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">
                            Izvor: {{ parse_url($article->source_url, PHP_URL_HOST) }}
                        </a>
                    </p>
                @endif
            </article>
        </div>
    </div>
</x-app-layout>
