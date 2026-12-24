<?php

namespace App\Http\Controllers;

use App\Models\Prompt;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    public function index()
    {
        $prompts = auth()->user()->prompts()->latest()->get();
        return view('prompts.index', compact('prompts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'system_prompt' => 'required|string',
            'model' => 'required|string|in:claude-haiku-5-5,claude-sonnet-5-6',
        ]);

        auth()->user()->prompts()->create($validated);

        return redirect()->route('prompts.index')->with('success', 'Стиль успешно создан!');
    }

    public function destroy(Prompt $prompt)
    {
        abort_if($prompt->user_id !== auth()->id(), 403);
        $prompt->delete();

        return redirect()->route('prompts.index')->with('success', 'Стиль удален.');
    }


    public function update(Request $request, Prompt $prompt)
    {
        abort_if($prompt->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'system_prompt' => 'required|string',
            'model' => 'required|string|in:claude-haiku-5-5,claude-sonnet-5-6',
        ]);

        $prompt->update($validated);

        return redirect()->route('prompts.index')->with('success', 'Стиль успешно обновлен!');
    }
}
