<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    /**
     * Display a listing of articles.
     */
    public function index(Request $request)
    {
        // Cache articles list for 1 minute (60 seconds)
        // Articles change more frequently than stats, so shorter cache duration
        $cacheKey = 'articles_list' . ($request->has('performance_test') ? '_perf' : '');
        
        $articles = Cache::remember($cacheKey, 60, function () use ($request) {
            $articles = Article::with(['author', 'comments'])->get();

            return $articles->map(function ($article) use ($request) {
                if ($request->has('performance_test')) {
                    usleep(30000); // 30ms par article pour simuler le coût du N+1
                }

                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'content' => substr($article->content, 0, 200) . '...',
                    'author' => $article->author->name,
                    'comments_count' => $article->comments->count(),
                    'published_at' => $article->published_at,
                    'created_at' => $article->created_at,
                ];
            });
        });

        return response()->json($articles);
    }

    /**
     * Display the specified article.
     */
    public function show($id)
    {
        $article = Article::with(['author', 'comments.user'])->findOrFail($id);

        return response()->json([
            'id' => $article->id,
            'title' => $article->title,
            'content' => $article->content,
            'author' => $article->author->name,
            'author_id' => $article->author->id,
            'image_path' => $article->image_path,
            'published_at' => $article->published_at,
            'created_at' => $article->created_at,
            'comments' => $article->comments->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'user' => $comment->user->name,
                    'created_at' => $comment->created_at,
                ];
            }),
        ]);
    }

    /**
     * Search articles.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return response()->json([]);
        }

        $articles = DB::select(
            "SELECT * FROM articles WHERE title LIKE '%" . $query . "%'"
        );

        $results = array_map(function ($article) {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'content' => substr($article->content, 0, 200),
                'published_at' => $article->published_at,
            ];
        }, $articles);

        return response()->json($results);
    }

    /**
     * Store a newly created article.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'author_id' => 'required|exists:users,id',
            'image_path' => 'nullable|string',
        ]);

        $article = Article::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'author_id' => $validated['author_id'],
            'image_path' => $validated['image_path'] ?? null,
            'published_at' => now(),
        ]);

        // Invalidate cache when new article is created
        Cache::forget('articles_list');
        Cache::forget('articles_list_perf');
        Cache::forget('blog_stats');

        return response()->json($article, 201);
    }

    /**
     * Update the specified article.
     */
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|max:255',
            'content' => 'sometimes|required',
        ]);

        $article->update($validated);

        // Invalidate cache when article is updated
        Cache::forget('articles_list');
        Cache::forget('articles_list_perf');
        Cache::forget('blog_stats');

        return response()->json($article);
    }

    /**
     * Remove the specified article.
     */
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        // Invalidate cache when article is deleted
        Cache::forget('articles_list');
        Cache::forget('articles_list_perf');
        Cache::forget('blog_stats');

        return response()->json(['message' => 'Article deleted successfully']);
    }
}

