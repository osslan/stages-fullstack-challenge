<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CommentController extends Controller
{
    /**
     * Get comments for an article.
     */
    public function index($articleId)
    {
        $comments = Comment::where('article_id', $articleId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
    }

    /**
     * Store a new comment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'user_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        $comment = Comment::create($validated);
        $comment->load('user');

        // Invalidate cache when new comment is created
        Cache::forget('articles_list');
        Cache::forget('articles_list_perf');
        Cache::forget('blog_stats');

        return response()->json($comment, 201);
    }

    /**
     * Remove the specified comment.
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $articleId = $comment->article_id;

        $comment->delete();

        // Invalidate cache when comment is deleted
        Cache::forget('articles_list');
        Cache::forget('articles_list_perf');
        Cache::forget('blog_stats');

        $remainingComments = Comment::where('article_id', $articleId)->get();
        
        $response = [
            'message' => 'Comment deleted successfully',
            'remaining_count' => $remainingComments->count(),
        ];
        
        // Only include first_remaining if there are remaining comments
        if ($remainingComments->count() > 0) {
            $response['first_remaining'] = $remainingComments->first();
        }

        return response()->json($response);
    }

    /**
     * Update a comment.
     */
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($validated);

        // Invalidate cache when comment is updated
        Cache::forget('articles_list');
        Cache::forget('articles_list_perf');
        Cache::forget('blog_stats');

        return response()->json($comment);
    }
}

