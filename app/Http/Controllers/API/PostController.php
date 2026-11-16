<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function list()
    {
        $posts = Post::get();
        return response()->json([
            'data' => $posts,
        ], 201);
    }
    public function store(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required',
        ], [
            'title.required' => 'وارد کردن نام الزامی است.',
            'description.required' => 'وارد کردن یوزرنیم الزامی است.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post = new Post();
        $post->title = $req->title;
        $post->user_id = $req->user->id;
        $post->description = $req->description;
        $post->save();

        return response()->json([
            'data' => $post,
        ], 201);
    }
    public function edit(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required',
        ], [
            'title.required' => 'وارد کردن نام الزامی است.',
            'description.required' => 'وارد کردن یوزرنیم الزامی است.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $post = Post::findOrFail($id);
        $post->title = $req->title;
        $post->description = $req->description;
        $post->save();

        return response()->json([
            'data' => $post,
        ], 201);
    }
    public function delet($id)
    {
        $post = Post::findOrFail($id);
        $post->delet();

        return response()->json([
            'message' => 'post deleted',
        ], 201);
    }
}
