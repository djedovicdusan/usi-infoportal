{{-- Polje taga, zajednicko za create i edit --}}
<div>
    <x-input-label for="name" value="Naziv" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $tag->name)" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
