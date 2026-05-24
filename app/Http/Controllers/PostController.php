<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->success(Post::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validaotor = Validator::make($request->all(), [
            'title'       => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:200'],
        ]);

        if($validaotor->fails()){
            return $this->error($validaotor->errors(), 'Failed Validation', 422);
        }
        $post = Auth::user()->posts()->create($validaotor->validated());
        return $this->success($post, 'Post Created Successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $post = Post::find($id);
        if(!$post){
            return $this->error([], "Post with id {$id} not found", 404);
        }
        return $this->success(PostResource::make($post));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $post = Post::find($id);
        if(!$post){
            return $this->error([], "Post with id {$id} not found", 404);
        }
        
        $validator = Validator::make($request->all(), [
            'title'       => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:200'],
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(), 'Failed Validation', 422);
        }

        if($post->user_id !== Auth::id()){
            return $this->error($validator->errors(), 'You are not allowed to update this post', 403);
        }
        
        $post->update($validator->validated());

        return $this->success($post, 'Post Updated Successfully', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return $this->error([], "Post with id {$id} not found", 404);
        }

        if($post->user_id !== Auth::id()){
            return $this->error($validator->errors(), 'You are not allowed to delete this post', 403);
        }
        $post->delete();
        return $this->success([], 'Post Deleted Successfully', 200);

    }
}
