<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Services\BlogService;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use JsonApiResponse;

    public function __construct(private BlogService $blogService) {}
    public function index(Request $request)
    {
        $search = $request->input('search');

        $blogs = Blog::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('blogs.index', compact('blogs', 'search'));
    }
    public function create()
    {
        return view('blogs.create');
    }

    public function store(StoreBlogRequest $request)
    {
        $blog = $this->blogService->create($request->validated(), $request->user()->id);

        if ($request->expectsJson()) {
            return $this->successResponse(new BlogResource($blog), 'Blog created successfully', 201);
        }

        return redirect()->route('blogs.index')->with('success', 'Blog berhasil disimpan.');
    }

    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $blog = $this->blogService->update($blog, $request->validated());

        if ($request->expectsJson()) {
            return $this->successResponse(new BlogResource($blog), 'Blog updated successfully');
        }

        return redirect()->route('blogs.index')->with('success', 'Blog berhasil diperbarui.');
    }

    public function destroy(Request $request, Blog $blog)
    {
        $this->blogService->delete($blog);

        if ($request->expectsJson()) {
            return $this->successResponse(null, 'Blog deleted successfully');
        }

        return redirect()->route('blogs.index')->with('success', 'Blog berhasil dihapus.');
    }

        public function trash()
    {
        $blogs = Blog::onlyTrashed()->with('user')->latest()->paginate(10);
        return view('blogs.trash', compact('blogs'));
    }

    public function forceDelete($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        
        if ($blog->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($blog->image);
        }
        
        $blog->forceDelete();
        return redirect()->route('blogs.trash')->with('success', 'Blog dihapus permanen.');
    }

        public function pdf(Blog $blog)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('blogs.pdf', compact('blog'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download("{$blog->slug}.pdf");
    }
}