<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $posts = $category->posts()->latest()->get();

        return view('category', [
            'category' => $category,
            'posts' => $posts
        ]);
    }
}
