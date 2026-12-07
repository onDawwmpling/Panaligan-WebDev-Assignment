<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index(){
        return redirect()->route('blog.list');
    }

    public function blogsView() {
        $thoughts = Blog::with('user')->latest()->get();
        return view('Pages.blogspage', compact('thoughts'));
    }

    public function newBlogView() {
        $users = User::orderBy('name')->get();
        return view('Pages.createpage', compact('users'));
    }

    public function addBlog(Request $request) {
        DB::table('blogs')->insert([
        'user_id' => $request->input('user_id'),
        'title' => $request->input('title'),
        'description' => $request->input('description'),
        'body' => $request->input('body'),
        'created_at' => now(),
        'updated_at' => now(),
        ]);

        return redirect()->route('blog.list');
    }
}
