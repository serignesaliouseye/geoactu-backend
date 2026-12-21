<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleListResource;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // GET /api/articles?category=sport&per_page=12
    public function index(Request $request)
    {
        $perPage = min((int) $request->integer('per_page', 12), 50);

        $articles = Article::published()
            ->with(['category', 'author'])
            ->when($request->query('category'), function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->latest('published_at')
            ->paginate($perPage);

        return ArticleListResource::collection($articles);
    }

    // GET /api/articles/featured
    public function featured()
    {
        $articles = Article::published()
            ->where('is_featured', true)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        return ArticleListResource::collection($articles);
    }

    // GET /api/articles/popular
    public function popular()
    {
        $articles = Article::published()
            ->with(['category', 'author'])
            ->orderByDesc('views_count')
            ->limit(10)
            ->get();

        return ArticleListResource::collection($articles);
    }

    // GET /api/articles/search?q=mot
    public function search(Request $request)
    {
        $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);

        $articles = Article::published()
            ->search($request->query('q'))
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return ArticleListResource::collection($articles);
    }

    // GET /api/articles/{slug}
    public function show(string $slug)
    {
        $article = Article::published()
            ->with(['category', 'author', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with('category')
            ->latest('published_at')
            ->limit(4)
            ->get();

        return (new ArticleResource($article))->additional([
            'related' => ArticleListResource::collection($related),
        ]);
    }
}