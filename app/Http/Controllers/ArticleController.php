<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = auth()->user()->articles()
            ->with('source')
            ->latest()
            ->paginate(15);

        return view('dashboard', compact('articles'));
    }
}
