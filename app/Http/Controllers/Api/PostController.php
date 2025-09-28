<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response(Post::with('user', 'category')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            $validate = Validator::make($request->all(), [
                'title' => 'required|string',
                'body' => 'required|string',
                'category_id' => 'required|exists:categories,id',
            ]);
            if ($validate->fails()) {
                return response($validate->errors());
            }
            $slug = Str::slug($request->title);

            $originalSlug = $slug;
            $count = 1;
            while (Post::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $post =  $user->posts()->create(
                [
                    'title' => $request->title,
                    'slug' => $slug,
                    'body' => $request->body,
                    'category_id' => $request->category_id,
                    'image' => $request->image,
                ]
            );
            return response()->json($post);
        }
        return response()->json('Auth Required');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        if ($post)
            $post->with('user', 'category')->latest()->get();
        else
            $post = "Post Not Found!";
        return response($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = auth()->user();
        if ($user) {
            $post = Post::find(id: $id);
            if (!$post) {
                return response()->json(['Message: ' => "This post isn't in DB!"], 404);
            }
            if ($post->user_id !== auth()->id()) {
                return response()->json([$user->getPermissionsViaRoles()], 403);
            }
            $validate = Validator::make($request->all(), [
                'title' => 'sometimes|required|string',
                'body' => 'sometimes|required|string',
                'category_id' => 'sometimes|required|exists:categories,id',
            ]);
            if ($validate->fails()) {
                return response($validate->errors());
            }
            $data = $request->all();
            if ($request->title) {
                $slug = Str::slug($request->title);

                $originalSlug = $slug;
                $count = 1;
                while (Post::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $count++;
                }
                $data['slug'] = $slug;
            }
            $post->update($data);

            // $post->update($request->all());
            return response()->json($post);
        }
        return response()->json('Auth Required');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find(id: $id);
        if (!$post) {
            return response()->json(['Message: ' => "This post isn't in DB!"], 404);
        }
        if ($post->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $post->delete();
        return response()->json([$post, 'Deleted']);
    }
}
