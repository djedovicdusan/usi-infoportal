<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Komentari koji čekaju odobrenje
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            {{-- UC4, korak 2: tekst, autor, clanak i vreme --}}
            @forelse ($comments as $comment)
                <div class="p-6 bg-white shadow sm:rounded-lg">
                    <p class="text-gray-800">{{ $comment->body }}</p>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ $comment->user->name }} · {{ $comment->created_at->format('d.m.Y. H:i') }} ·
                        <a href="{{ route('articles.show', $comment->article) }}" class="text-indigo-600 hover:underline">{{ $comment->article->title }}</a>
                    </p>
                    <div class="mt-4 flex gap-3">
                        <form method="POST" action="{{ route('comments.approve', $comment) }}">
                            @csrf
                            @method('PATCH')
                            <x-primary-button>Odobri</x-primary-button>
                        </form>
                        {{-- UC4, alternativni tok: brisanje tek posle potvrde --}}
                        <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Da li sigurno želite da obrišete komentar?')">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Obriši</x-danger-button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="p-6 bg-white shadow sm:rounded-lg text-gray-600">Nema komentara koji čekaju odobrenje</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
