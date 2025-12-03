<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    /**
     * List all posts
     *
     * Retrieve a paginated list of all blog posts. Use query parameters to filter and paginate results.
     *
     * @return AnonymousResourceCollection<PostResource>
     */
    public function index(): AnonymousResourceCollection
    {
        $posts = Post::latest()->paginate(15);

        return PostResource::collection($posts);
    }

    /**
     * Create a new post
     *
     * Store a newly created post in the database. All fields are validated according to the rules defined in StorePostRequest.
     */
    public function store(StorePostRequest $request): PostResource
    {
        $post = Post::create($request->validated());

        return new PostResource($post);
    }

    /**
     * Get a single post
     *
     * Retrieve detailed information about a specific post by its ID.
     */
    public function show(Post $post): PostResource
    {
        return new PostResource($post);
    }

    /**
     * Update an existing post
     *
     * Update the specified post with new data. All fields are validated.
     */
    public function update(StorePostRequest $request, Post $post): PostResource
    {
        $post->update($request->validated());

        return new PostResource($post);
    }

    /**
     * Delete a post
     *
     * Remove the specified post from the database permanently.
     */
    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}
