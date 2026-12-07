<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function addUserView(){
        $users = User::withCount('thoughts')->get();
        return view('Pages.userspage', compact('users'));
    }

    public function addUser(Request $request){
        $name = $request->input('author_name');
        $email = $request->input('author_email');

        if (DB::table('users')->where('email', $email)->exists()) {
            return redirect()->route('blog.users')->with('error', 'That email is already registered.')->withInput();
        }

        DB::table('users')->insert([
            "name" => $name,
            "email" => $email,
            "created_at" => now()
        ]);

        return redirect()->route('blog.users')->with('success', 'Author saved.')->withInput();
    }

    public function usersView (){
        $users = DB::table('users')->get();
        return view('blog.users', compact('users'));
    }
}
