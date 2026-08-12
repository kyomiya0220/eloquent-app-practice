<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // 1. 投稿一覧を表示
    public function index()
    {
        $posts = Post::all(); // 全ての投稿を取得
        return view('posts.index', compact('posts')); // postsフォルダ内のindex.blade.phpを表示
    }

    // 2. 新規作成画面を表示
    public function create()
    {
        return view('posts.create');
    }

    // 3. 新規投稿を保存
    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required']); // 簡易バリデーション
        Post::create($request->all());
        return redirect()->route('posts.index'); // 一覧画面にリダイレクト
    }

    // 4. 編集画面を表示
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    // 5. 投稿を更新
    public function update(Request $request, Post $post)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);
        $post->update($request->all());
        return redirect()->route('posts.index');
    }

    // 6. 投稿を削除
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }

}


