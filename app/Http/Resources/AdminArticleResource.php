<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'featured_image' => $this->featured_image,
            'image_caption' => $this->image_caption,
            'source' => $this->source,
            'status' => $this->status,
            'rejection_reason' => $this->rejection_reason,
            'is_featured' => $this->is_featured,
            'comments_enabled' => $this->comments_enabled,
            'views_count' => $this->views_count,
            'reading_time' => $this->reading_time,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'published_at' => $this->published_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'author' => $this->whenLoaded('author', fn () => [
                'id' => $this->author->id,
                'name' => $this->author->name,
            ]),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')),
            // Permet au frontend d'afficher uniquement les boutons autorisés
            'can' => [
                'update' => $user->can('update', $this->resource),
                'submit' => $user->can('submit', $this->resource),
                'review' => $user->can('review', $this->resource),
                'publish' => $user->can('publish', $this->resource),
                'archive' => $user->can('archive', $this->resource),
                'delete' => $user->can('delete', $this->resource),
            ],
        ];
    }
}