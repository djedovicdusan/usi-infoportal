{{-- Polja clanka, zajednicka za create i edit (UC1, korak 4) --}}
{{-- old() vraca vrednost koju je korisnik poslao ako je bilo greske, inace vrednost iz clanka --}}
<div>
    <x-input-label for="title" value="Naslov" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $article->title)" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div>
    <x-input-label for="lead" value="Uvod" />
    <textarea id="lead" name="lead" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('lead', $article->lead) }}</textarea>
    <x-input-error :messages="$errors->get('lead')" class="mt-2" />
</div>

<div>
    <x-input-label for="body" value="Tekst" />
    <textarea id="body" name="body" rows="10" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('body', $article->body) }}</textarea>
    <x-input-error :messages="$errors->get('body')" class="mt-2" />
</div>

<div>
    <x-input-label for="category_id" value="Kategorija" />
    <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
        <option value="">Izaberite kategoriju</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>

{{-- Tagovi su polja za cekiranje; forma salje niz tags[] sa id-jevima cekiranih --}}
<div>
    <x-input-label value="Tagovi" />
    {{-- Posle greske vazi ono sto je poslato, i kad nista nije cekirano; inace tagovi iz baze --}}
    @php($izabrani = session()->hasOldInput() ? old('tags', []) : $article->tags->pluck('id')->all())
    <div class="mt-1 h-48 overflow-y-auto border border-gray-300 rounded-md p-3 grid grid-cols-2 sm:grid-cols-3 gap-1">
        @foreach ($tags as $tag)
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $izabrani)) class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                {{ $tag->name }}
            </label>
        @endforeach
    </div>
    <x-input-error :messages="$errors->get('tags')" class="mt-2" />
    {{-- Greska za jedan tag ima kljuc tags.0, tags.1 itd, pa je hvata zvezdica --}}
    <x-input-error :messages="$errors->first('tags.*')" class="mt-2" />
</div>

<div>
    <x-input-label for="source_url" value="Link ka izvoru" />
    <x-text-input id="source_url" name="source_url" type="url" class="mt-1 block w-full" :value="old('source_url', $article->source_url)" />
    <x-input-error :messages="$errors->get('source_url')" class="mt-2" />
</div>
