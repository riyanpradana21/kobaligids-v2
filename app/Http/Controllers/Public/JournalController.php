<?php

namespace App\Http\Controllers\Public;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends BasePublicController
{
    public function index(Request $request): View
    {
        $this->trackPageView($request, 'journal_index');

        $query = Article::with(['category', 'tags', 'translations', 'author'])
            ->where('status', 'published');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $request->tag));
        }

        $articles = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::where('type', 'article')->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('public.journal.index', [
            'articles' => $articles,
            'categories' => $categories,
            'tags' => $tags,
            'whatsappUrl' => $this->whatsappUrl(),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $article = Article::with(['category', 'tags', 'translations', 'author', 'seo'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $article->increment('view_count');
        $this->trackPageView($request, 'Article', $article->id);

        $related = Article::with(['category', 'translations'])
            ->where('status', 'published')
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $waMessage = "Hello Kobaligids, I just read '{$article->localized_title}' and have a question about visiting Bali.";

        return view('public.journal.show', [
            'article' => $article,
            'related' => $related,
            'whatsappUrl' => $this->whatsappUrl($waMessage),
        ]);
    }
}
