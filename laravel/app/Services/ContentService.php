<?php

namespace App\Services;

use Corcel\Model\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;

class ContentService
{
    public function getPage(string $slug): ?Post
    {
        try {
            return Post::type('page')
                ->slug($slug)
                ->published()
                ->first();
        } catch (QueryException) {
            return null;
        }
    }

    public function getServices(?int $limit = null): Collection
    {
        try {
            $query = Post::type('dental_service')
                ->published()
                ->orderBy('menu_order', 'asc');

            if ($limit) {
                $query->limit($limit);
            }

            return $query->get();
        } catch (QueryException) {
            return new Collection();
        }
    }

    public function getTeamMembers(?int $limit = null): Collection
    {
        try {
            $query = Post::type('team_member')
                ->published()
                ->orderBy('menu_order', 'asc');

            if ($limit) {
                $query->limit($limit);
            }

            return $query->get();
        } catch (QueryException) {
            return new Collection();
        }
    }
}
