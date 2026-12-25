<?php

namespace App\Http\Controllers;

use App\Models\BaseDeConnaissance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BaseDeConnaissanceController extends Controller
{
    public function index(Request $request)
    {
        $query = BaseDeConnaissance::with('auteur');

        if ($q = trim((string) $request->get('q'))) {
            $query->where(function ($sq) use ($q) {
                $sq->where('titre', 'like', "%{$q}%")
                    ->orWhere('categorie', 'like', "%{$q}%")
                    ->orWhere('probleme', 'like', "%{$q}%")
                    ->orWhere('solution', 'like', "%{$q}%");
            });
        }

        if ($categorie = $request->get('categorie')) {
            $query->where('categorie', $categorie);
        }

        $articles = $query->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $categories = BaseDeConnaissance::CATEGORIES;
        $categoriesPresentes = BaseDeConnaissance::query()
            ->whereNotNull('categorie')
            ->distinct()
            ->orderBy('categorie')
            ->pluck('categorie');

        return view('base-connaissance.index', compact('articles', 'categories', 'categoriesPresentes'));
    }

    public function create()
    {
        Gate::authorize('create', BaseDeConnaissance::class);

        return view('base-connaissance.create', [
            'categories' => BaseDeConnaissance::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', BaseDeConnaissance::class);

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'categorie' => ['required', Rule::in(BaseDeConnaissance::CATEGORIES)],
            'probleme' => ['required', 'string'],
            'solution' => ['required', 'string'],
        ]);

        $data['id_auteur'] = Auth::id();

        BaseDeConnaissance::create($data);

        return redirect()->route('base-connaissance.index')
            ->with('success', "L'article a été publié dans la base de connaissances.");
    }

    public function show(BaseDeConnaissance $article)
    {
        return view('base-connaissance.show', [
            'article' => $article->load('auteur'),
        ]);
    }

    public function edit(BaseDeConnaissance $article)
    {
        Gate::authorize('update', $article);

        return view('base-connaissance.edit', [
            'article' => $article,
            'categories' => BaseDeConnaissance::CATEGORIES,
        ]);
    }

    public function update(Request $request, BaseDeConnaissance $article)
    {
        Gate::authorize('update', $article);

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'categorie' => ['required', Rule::in(BaseDeConnaissance::CATEGORIES)],
            'probleme' => ['required', 'string'],
            'solution' => ['required', 'string'],
        ]);

        $article->update($data);

        return redirect()->route('base-connaissance.index')
            ->with('success', "L'article a été mis à jour.");
    }

    public function destroy(BaseDeConnaissance $article)
    {
        Gate::authorize('delete', $article);

        $titre = $article->titre;
        $article->delete();

        return redirect()->route('base-connaissance.index')
            ->with('success', "L'article « {$titre} » a été supprimé.");
    }
}
