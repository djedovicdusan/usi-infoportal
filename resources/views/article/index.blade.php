<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                @can('publish-articles') Članci @else Moji članci @endcan
            </h2>
            <a href="{{ route('articles.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Novi članak
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- UC1, korak 2: lista clanaka sa statusima --}}
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">Naslov</th>
                            @can('publish-articles')
                                <th class="px-4 py-3 font-medium">Autor</th>
                            @endcan
                            <th class="px-4 py-3 font-medium">Kategorija</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Izmenjen</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($articles as $article)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('articles.show', $article) }}" class="text-indigo-600 hover:underline">{{ $article->title }}</a>
                                </td>
                                @can('publish-articles')
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $article->author->name }}</td>
                                @endcan
                                <td class="px-4 py-3 whitespace-nowrap">{{ $article->category->name }}</td>
                                <td class="px-4 py-3"><x-article-status :status="$article->status" /></td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $article->updated_at->format('d.m.Y. H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right space-x-3">
                                    @can('update-article', $article)
                                        <a href="{{ route('articles.edit', $article) }}" class="text-indigo-600 hover:underline">Izmeni</a>
                                    @endcan
                                    @can('submit-article', $article)
                                        <form method="POST" action="{{ route('articles.submit', $article) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-indigo-600 hover:underline">Pošalji na pregled</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-600">Još nema članaka</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 px-4 sm:px-0">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
