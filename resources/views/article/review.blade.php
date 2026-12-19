<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Na pregledu
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- UC2, korak 2: naslov, autor, kategorija i vreme slanja --}}
            @if ($articles->isEmpty())
                <p class="p-6 bg-white shadow sm:rounded-lg text-gray-600">Nema članaka na pregledu</p>
            @else
                <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-4 py-3 font-medium">Naslov</th>
                                <th class="px-4 py-3 font-medium">Autor</th>
                                <th class="px-4 py-3 font-medium">Kategorija</th>
                                <th class="px-4 py-3 font-medium">Vreme slanja</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($articles as $article)
                                <tr>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('articles.show', $article) }}" class="text-indigo-600 hover:underline">{{ $article->title }}</a>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $article->author->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $article->category->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $article->updated_at->format('d.m.Y. H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
