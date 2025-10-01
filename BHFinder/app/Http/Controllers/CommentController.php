<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a new comment or reply for a room.
     */
    public function store(Request $request, $roomId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id' // ✅ allow replies
        ]);

        Comment::create([
            'room_id'   => $roomId,
            'user_id'   => Auth::id(),
            'content'   => $request->input('content'),
            'parent_id' => $request->input('parent_id'), // ✅ reply to comment
        ]);

        return redirect()->back()->with('success', 'Comment posted!');
    }

    /**
     * Update an existing comment.
     */
    public function update(Request $request, Comment $comment)
    {
        // ✅ Only owner can edit
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment->update([
            'content' => $request->input('content'),
        ]);

        return redirect()->back()->with('success', 'Comment updated!');
    }

    /**
     * Delete a comment (and its replies).
     */
    public function destroy(Comment $comment)
    {
        // ✅ Only owner can delete
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted!');
    }
}
