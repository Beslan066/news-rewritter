<?php

namespace App\Http\Controllers;

use App\Jobs\RewriteArticleJob;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $sources = $user->sources()->get();

        $query = $user->articles()
            ->with('source')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($request->filled('source_id')) {
            $query->where('source_id', $request->input('source_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('rewritten_text', 'like', "%{$search}%")
                  ->orWhere('original_title', 'like', "%{$search}%")
                  ->orWhere('original_text', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(10)->withQueryString();
        $channels = $user->publishChannels()->where('is_active', true)->get();

        return view('dashboard', compact('articles', 'sources', 'channels'));

    }

    public function update(Request $request, Article $article)
    {
        abort_if($article->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'rewritten_text' => 'required|string',
        ]);

        $article->update([
            'rewritten_text' => trim($validated['rewritten_text']),
        ]);

        return back()->with('success', 'Правки сохранены.');
    }

    public function regenerate(Article $article)
    {
        abort_if($article->user_id !== auth()->id(), 403);

        if (!auth()->user()->hasActiveSubscription()) {
            return redirect()->route('billing.index')
                ->with('error', 'Недостаточно токенов или не оплачен тариф.');
        }

        $article->update(['status' => 'pending']);
        RewriteArticleJob::dispatch($article);

        return back()->with('success', 'Статья отправлена на обработку нейросетью.');
    }

    public function contacts()
    {

        return view('contacts');
    }

    public function destroy(Article $article)
    {
        abort_if($article->user_id !== auth()->id(), 403);
        $article->delete();

        return back()->with('success', 'Карточка удалена из ленты.');
    }

    public function uploadImage(Request $request, Article $article)
    {
        abort_if($article->user_id !== auth()->id(), 403);

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
        }

        $path = $request->file('image')->store('articles', 'public');
        $article->update(['image_path' => $path]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'image_url' => asset('storage/' . $path),
            ]);
        }

        return back()->with('success', 'Фото прикреплено к посту.');
    }

    public function deleteImage(Request $request, Article $article)
    {
        abort_if($article->user_id !== auth()->id(), 403);

        if ($article->image_path) {
            Storage::disk('public')->delete($article->image_path);
            $article->update(['image_path' => null]);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Фото откреплено.');
    }
}