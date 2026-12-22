<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Resources\AdminArticleResource;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    // GET /api/admin/articles?status=draft&category=1&q=mot&trashed=1
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Article::class);

        $user = $request->user();
        $isEditorial = $user->hasRole('redacteur_en_chef', 'editeur');

        $query = Article::query()->with(['category', 'author']);

        // Un journaliste ne voit que ses propres articles
        if (! $isEditorial) {
            $query->where('author_id', $user->id);
        }

        if ($request->boolean('trashed') && $user->hasRole('redacteur_en_chef')) {
            $query->onlyTrashed();
        }

        $articles = $query
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('category'), fn ($q, $c) => $q->where('category_id', $c))
            ->when($isEditorial && $request->query('author'), fn ($q, $a) => $q->where('author_id', $a))
            ->search($request->query('q'))
            ->latest()
            ->paginate(min($request->integer('per_page', 15), 50));

        return AdminArticleResource::collection($articles);
    }

    // POST /api/admin/articles
    public function store(ArticleRequest $request)
    {
        Gate::authorize('create', Article::class);

        $data = $this->prepare($request);
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $article = Article::create([
            ...$data,
            'author_id' => $request->user()->id,
            'slug' => $this->uniqueSlug($data['title']),
            'status' => 'draft',
        ]);

        $this->syncTags($article, $tags);

        return (new AdminArticleResource($article->load(['category', 'author', 'tags'])))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/admin/articles/{article}
    public function show(Article $article)
    {
        Gate::authorize('view', $article);

        return new AdminArticleResource($article->load(['category', 'author', 'tags']));
    }

    // PUT/PATCH /api/admin/articles/{article}
    public function update(ArticleRequest $request, Article $article)
    {
        Gate::authorize('update', $article);

        $data = $this->prepare($request);
        $tags = $data['tags'] ?? null;
        unset($data['tags']);

        $article->update($data);

        if ($tags !== null) {
            $this->syncTags($article, $tags);
        }

        return new AdminArticleResource($article->load(['category', 'author', 'tags']));
    }

    // DELETE /api/admin/articles/{article}  (corbeille)
    public function destroy(Article $article): JsonResponse
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return response()->json(['message' => 'Article déplacé dans la corbeille.']);
    }

    // POST /api/admin/articles/{id}/restore
    public function restore(int $id)
    {
        $article = Article::onlyTrashed()->findOrFail($id);
        Gate::authorize('restore', $article);

        $article->restore();

        return new AdminArticleResource($article->load(['category', 'author', 'tags']));
    }

    // DELETE /api/admin/articles/{id}/force  (admin uniquement)
    public function forceDelete(int $id): JsonResponse
    {
        $article = Article::withTrashed()->findOrFail($id);
        Gate::authorize('forceDelete', $article);

        $article->tags()->detach();
        $article->forceDelete();

        return response()->json(['message' => 'Article supprimé définitivement.']);
    }

    /* ---------- Méthodes utilitaires ---------- */

    private function prepare(ArticleRequest $request): array
    {
        $data = $request->validated();

        if (! $request->user()->hasRole('redacteur_en_chef')) {
            unset($data['is_featured']);
        }

        if (isset($data['content'])) {
            $data['content'] = $this->cleanContent($data['content']);
            $data['reading_time'] = $this->readingTime($data['content']);
        }

        return $data;
    }

    private function cleanContent(string $html): string
    {
        $allowed = '<p><br><h2><h3><strong><b><em><i><u><ul><ol><li><blockquote><a><img><figure><figcaption><table><thead><tbody><tr><th><td>';

        return strip_tags($html, $allowed);
    }

    private function readingTime(string $html): int
    {
        $words = preg_split('/\s+/u', trim(strip_tags($html)), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / 200));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 200, '') ?: 'article';
        $slug = $base;
        $i = 2;

        while (Article::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function syncTags(Article $article, array $names): void
    {
        $ids = collect($names)
            ->map(fn ($n) => trim($n))
            ->filter(fn ($n) => Str::slug($n) !== '')
            ->unique()
            ->map(fn ($n) => Tag::firstOrCreate(
                ['slug' => Str::slug($n)],
                ['name' => $n]
            )->id)
            ->all();

        $article->tags()->sync($ids);
    }
}