<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Izmena kategorije
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('categories.update', $category) }}" class="p-6 bg-white shadow sm:rounded-lg space-y-6">
                @csrf
                @method('PUT')

                @include('category.partials.form')

                <div class="flex items-center gap-4">
                    <x-primary-button>Sačuvaj</x-primary-button>
                    <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline">Odustani</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
