<?php

namespace App\Http\Controllers;

use App\Http\Requests\TagStoreRequest;
use App\Http\Requests\TagUpdateRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        return view('tag.index', [
            'tags' => Tag::withCount('articles')->orderBy('name')->paginate(50),
        ]);
    }

    public function create(Request $request): View
    {
        return view('tag.create', [
            'tag' => new Tag,
        ]);
    }

    public function store(TagStoreRequest $request): RedirectResponse
    {
        Tag::create($request->validated());

        return redirect()->route('tags.index')->with('poruka', 'Tag je dodat');
    }

    public function edit(Request $request, Tag $tag): View
    {
        return view('tag.edit', [
            'tag' => $tag,
        ]);
    }

    public function update(TagUpdateRequest $request, Tag $tag): RedirectResponse
    {
        $tag->update($request->validated());

        return redirect()->route('tags.index')->with('poruka', 'Tag je sačuvan');
    }

    // Veze sa clancima (article_tag) brise baza sama: cascade iz migracije
    public function destroy(Request $request, Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('tags.index')->with('poruka', 'Tag je obrisan');
    }
}
