<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(5);
        return view('blogs.index', compact('blogs'));
    }
public function create()
{
    return view('blogs.create');
}
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'main_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('blogs', 'public');
        }

        Blog::create($data);
        return redirect()->route('blogs.index')->with('success', 'Blog əlavə edildi!');
    }

    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'main_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            if ($blog->main_image) {
                Storage::disk('public')->delete($blog->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('blogs', 'public');
        }

        $blog->update($data);
        return redirect()->route('blogs.index')->with('success', 'Blog yeniləndi!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->main_image) {
            Storage::disk('public')->delete($blog->main_image);
        }
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blog silindi!');
    }
}
