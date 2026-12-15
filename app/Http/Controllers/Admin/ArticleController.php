<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.articles.index', ['articles' => Article::with('author')->latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.articles.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:180','unique:articles,title'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['required','string','max:50000'],
            'status' => ['required','in:draft,published'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success','Artikel berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article): RedirectResponse
    {
        return redirect()->route('admin.articles.edit', $article);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:180','unique:articles,title,' . $article->id],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['required','string','max:50000'],
            'status' => ['required','in:draft,published'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'published'
            ? ($article->published_at ?? now())
            : null;
        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success','Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        return back()->with('success','Artikel berhasil dihapus.');
    }
}
