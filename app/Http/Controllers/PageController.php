<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PageController extends Controller
{
    public function home()
    {

        $posts = Post::latest()->take(3)->get();

        return view('home', [
            'posts' => $posts
        ]);
    }
    public function aboutUs()
    {
        
        return view('about-us');
    }
}
