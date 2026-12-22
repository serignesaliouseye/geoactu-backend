<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ArticleWorkflowController extends Controller
{
    // draft / rejected -> pending
    public function submit(Request $request, Article $article)
    {
        Gate::authorize('submit', $article);

        $article->update([
            'status' => 'pending',
            'submitted_at' => now(),
            'rejection_reason' => null,
        ]);

        return $this->respond($article);
    }

    // pending -> in_review
    public function startReview(Request $request, Article $article)
    {
        Gate::authorize('review', $article);

        $article->update([
            'status' => 'in_review',
            'reviewed_by' => $request->user()->id,
        ]);

        return $this->respond($article);
    }

    // pending / in_review -> approved
    public function approve(Request $request, Article $article)
    {
        Gate::authorize('review', $article);

        $article->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => null,
        ]);

        return $this->respond($article);
    }

    // pending / in_review -> rejected (motif obligatoire)
    public function reject(Request $request, Article $article)
    {
        Gate::authorize('review', $article);

        $data = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $article->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => $data['reason'],
        ]);

        return $this->respond($article);
    }

    // -> published (maintenant) ou scheduled (date future)
    public function publish(Request $request, Article $article)
    {
        Gate::authorize('publish', $article);

        $data = $request->validate([
            'published_at' => ['nullable', 'date', 'after:now'],
        ]);

        $scheduled = ! empty($data['published_at']);

        $article->update([
            'status' => $scheduled ? 'scheduled' : 'published',
            'published_at' => $scheduled ? $data['published_at'] : now(),
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => null,
        ]);

        return $this->respond($article);
    }

    // published -> archived
    public function archive(Request $request, Article $article)
    {
        Gate::authorize('archive', $article);

        $article->update(['status' => 'archived']);

        return $this->respond($article);
    }

    private function respond(Article $article)
    {
        return new AdminArticleResource($article->load(['category', 'author', 'tags']));
    }
}