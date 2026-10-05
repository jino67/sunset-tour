<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Categorie;
use App\Support\OptimiseImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use OptimiseImage;

    public function index(): View
    {
        $articles = Article::with('categorie')
            ->orderByDesc('date_publication')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.create', ['categories' => Categorie::ordonnees()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->stockerImageOptimisee($request->file('image'), 'blog', 1600);
        }

        $article = Article::create($data);
        $this->appliquerUneSeuleUne($article);

        return redirect()->route('admin.articles.index')->with('status', 'Article enregistré.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => Categorie::ordonnees()->get(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->stockerImageOptimisee($request->file('image'), 'blog', 1600);
        }

        $article->update($data);
        $this->appliquerUneSeuleUne($article);

        return redirect()->route('admin.articles.index')->with('status', 'Article mis à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Article supprimé.');
    }

    /**
     * Upload d'une image insérée dans le corps via l'éditeur Trix (AJAX).
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpeg,jpg,png,webp', 'max:15360'],
        ]);

        try {
            $rel = $this->stockerImageOptimisee($request->file('file'), 'blog', 1400);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['url' => asset('media/images/'.$rel)]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:180'],
            'categorie_id' => ['nullable', 'exists:categories,id'],
            'chapo' => ['nullable', 'string', 'max:500'],
            'contenu' => ['nullable', 'string'],
            'auteur' => ['nullable', 'string', 'max:120'],
            'date_publication' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:15360'],
        ]);

        unset($data['image']);

        $data['a_la_une'] = $request->boolean('a_la_une');
        $data['publie'] = $request->boolean('publie');

        return $data;
    }

    /**
     * Un seul article "à la une" à la fois.
     */
    private function appliquerUneSeuleUne(Article $article): void
    {
        if ($article->a_la_une) {
            Article::where('id', '!=', $article->id)
                ->where('a_la_une', true)
                ->update(['a_la_une' => false]);
        }
    }
}
