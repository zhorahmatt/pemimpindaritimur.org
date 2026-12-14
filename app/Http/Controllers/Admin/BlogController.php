<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $search = trim((string) request('q', ''));
        $status = in_array(request('status'), ['published', 'archived'], true) ? request('status') : 'all';

        $blogs = Blog::query()
            ->select('id', 'title', 'slug', 'category', 'image', 'status', 'is_featured', 'updated_at')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return inertia('Admin/Blogs/Index', [
            'blogs' => $blogs,
            // Totals for the status tabs; they do not follow the search.
            'counts' => [
                'all'       => Blog::count(),
                'published' => Blog::where('status', 'published')->count(),
                'archived'  => Blog::where('status', 'archived')->count(),
            ],
            'filters' => ['q' => $search, 'status' => $status],
        ]);
    }

    public function create()
    {
        return inertia('Admin/Blogs/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|unique:blogs,title',
            'slug'        => 'required',
            'category'    => 'required',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'content'     => 'required',
            'status'      => 'required',
            'is_featured' => 'required',
        ], [
            'title.unique'     => 'Judul sudah digunakan. Gunakan judul lain.',
            'content.required' => 'Konten tidak boleh kosong.',
            'status.required'  => 'Status tidak boleh kosong.',
            'image.required'   => 'Gambar tidak boleh kosong.',
            'image.image'      => 'Gambar blog harus berupa file gambar.',
            'image.mimes'      => 'Gambar blog harus berekstensi jpg, jpeg, atau png.',
            'image.max'        => 'Ukuran gambar blog maksimal 10MB.',
        ]);

        $path_image = $request->file('image')->store('blogs', 'public');

        Blog::create([
            'title'       => $request->title,
            'slug'        => $request->slug,
            'category'    => $request->category,
            'image'       => $path_image,
            'content'     => $request->content,
            'status'      => $request->status,
            'is_featured' => $request->is_featured,
        ]);

        return redirect()->route('admin.blogs.index');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->image_name = basename($blog->image);

        return inertia('Admin/Blogs/Edit', [
            'blog' => $blog,
        ]);
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'       => 'required|unique:blogs,title,' . $blog->id,
            'slug'        => 'required',
            'category'    => 'required',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'content'     => 'required',
            'status'      => 'required',
            'is_featured' => 'required',
        ], [
            'title.unique'     => 'Judul sudah digunakan. Gunakan judul lain.',
            'content.required' => 'Konten tidak boleh kosong.',
            'status.required'  => 'Status tidak boleh kosong.',
            'image.image' => 'Gambar blog harus berupa file gambar.',
            'image.mimes' => 'Gambar blog harus berekstensi jpg, jpeg, atau png.',
            'image.max'   => 'Ukuran gambar blog maksimal 10MB.',
        ]);

        $path_image = $blog->image;
        if ($request->hasFile('image')) {
            if ($path_image && Storage::disk('public')->exists($path_image)) {
                Storage::disk('public')->delete($path_image);
            }

            $path_image = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'title'       => $request->title,
            'slug'        => $request->slug,
            'category'    => $request->category,
            'image'       => $path_image,
            'content'     => $request->content,
            'status'      => $request->status,
            'is_featured' => $request->is_featured,
        ]);

        return redirect()->route('admin.blogs.index');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index');
    }
}
