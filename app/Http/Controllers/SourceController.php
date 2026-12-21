<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index()
    {
        $sources = auth()->user()->sources()->with('prompt')->latest()->get();
        $prompts = auth()->user()->prompts()->get();
        return view('sources.index', compact('sources', 'prompts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:rss,web,telegram',
            'url' => 'required|string|max:500',
            'prompt_id' => 'nullable|exists:prompts,id',
        ]);

        auth()->user()->sources()->create($validated);

        return redirect()->route('sources.index')->with('success', 'Источник добавлен!');
    }

    public function destroy(Source $source)
    {
        abort_if($source->user_id !== auth()->id(), 403);
        $source->delete();

        return redirect()->route('sources.index')->with('success', 'Источник удален.');
    }
}
