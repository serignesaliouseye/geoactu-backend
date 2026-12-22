<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    private function isEditorial(User $user): bool
    {
        // hasRole() laisse toujours passer l'admin
        return $user->hasRole('redacteur_en_chef', 'editeur');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Article $article): bool
    {
        return $this->isEditorial($user) || $article->author_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Article $article): bool
    {
        if ($this->isEditorial($user)) {
            return true;
        }

        return $article->author_id === $user->id
            && in_array($article->status, ['draft', 'rejected'], true);
    }

    public function submit(User $user, Article $article): bool
    {
        return ($article->author_id === $user->id || $user->hasRole('redacteur_en_chef'))
            && in_array($article->status, ['draft', 'rejected'], true);
    }

    public function review(User $user, Article $article): bool
    {
        return $this->isEditorial($user)
            && in_array($article->status, ['pending', 'in_review'], true);
    }

    public function publish(User $user, Article $article): bool
    {
        return $user->hasRole('redacteur_en_chef') && $article->status !== 'published';
    }

    public function archive(User $user, Article $article): bool
    {
        return $user->hasRole('redacteur_en_chef') && $article->status === 'published';
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->hasRole('redacteur_en_chef');
    }

    public function restore(User $user, Article $article): bool
    {
        return $user->hasRole('redacteur_en_chef');
    }

    public function forceDelete(User $user, Article $article): bool
    {
        return $user->isAdmin();
    }
}