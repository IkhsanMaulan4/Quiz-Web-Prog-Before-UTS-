<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Writer;

class WriterController extends Controller
{
    public function index()
    {
        $writers = Writer::all();

        return view('writers', [
            'writers' => $writers
        ]);
    }

    public function show($writer)
    {
        $posts = $writer->posts()->latest()->get();

        return view('writer-detail', [
            'writer' => $writer,
            'posts' => $posts
        ]);
    }
}
