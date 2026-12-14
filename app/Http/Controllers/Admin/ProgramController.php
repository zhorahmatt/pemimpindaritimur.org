<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index()
    {
        $search = trim((string) request('q', ''));
        $status = in_array(request('status'), ['published', 'archived'], true) ? request('status') : 'all';

        $programs = Program::query()
            ->select('id', 'title', 'slug', 'phase', 'image', 'status', 'is_featured', 'updated_at')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return inertia('Admin/Programs/Index', [
            'programs' => $programs,
            // Totals for the status tabs; they do not follow the search.
            'counts' => [
                'all'       => Program::count(),
                'published' => Program::where('status', 'published')->count(),
                'archived'  => Program::where('status', 'archived')->count(),
            ],
            'filters' => ['q' => $search, 'status' => $status],
        ]);
    }

    public function create()
    {
        return inertia('Admin/Programs/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|unique:programs,title',
            'slug'        => 'required',
            'phase'       => 'required',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'content'     => 'required',
            'status'      => 'required',
            'is_featured' => 'required',
        ], [
            'title.unique'     => 'Judul sudah digunakan. Gunakan judul lain.',
            'content.required' => 'Konten tidak boleh kosong.',
            'status.required'  => 'Status tidak boleh kosong.',
            'image.required'   => 'Gambar tidak boleh kosong.',
            'image.image' => 'Gambar program harus berupa file gambar.',
            'image.mimes' => 'Gambar program harus berekstensi jpg, jpeg, atau png.',
            'image.max'   => 'Ukuran gambar program maksimal 10MB.',
        ]);

        $path_image = $request->file('image')->store('programs', 'public');

        Program::create([
            'title'       => $request->title,
            'slug'        => $request->slug,
            'phase'       => $request->phase,
            'image'       => $path_image,
            'content'     => $request->content,
            'status'      => $request->status,
            'is_featured' => $request->is_featured,
        ]);

        return redirect()->route('admin.programs.index');
    }

    public function edit($id)
    {
        $program = Program::findOrFail($id);
        $program->image_name = basename($program->image);

        return inertia('Admin/Programs/Edit', [
            'program' => $program,
        ]);
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'title'       => 'required|unique:programs,title,' . $program->id,
            'slug'        => 'required',
            'phase'       => 'required',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'content'     => 'required',
            'status'      => 'required',
            'is_featured' => 'required',
        ], [
            'title.unique'     => 'Judul sudah digunakan. Gunakan judul lain.',
            'content.required' => 'Konten tidak boleh kosong.',
            'status.required'  => 'Status tidak boleh kosong.',
            'image.image' => 'Gambar program harus berupa file gambar.',
            'image.mimes' => 'Gambar program harus berekstensi jpg, jpeg, atau png.',
            'image.max'   => 'Ukuran gambar program maksimal 10MB.',
        ]);

        $path_image = $program->image;
        if ($request->hasFile('image')) {
            if ($path_image && Storage::disk('public')->exists($path_image)) {
                Storage::disk('public')->delete($path_image);
            }

            $path_image = $request->file('image')->store('programs', 'public');
        }

        $program->update([
            'title'       => $request->title,
            'slug'        => $request->slug,
            'phase'       => $request->phase,
            'image'       => $path_image,
            'content'     => $request->content,
            'status'      => $request->status,
            'is_featured' => $request->is_featured,
        ]);

        return redirect()->route('admin.programs.index');
    }

    public function destroy($id)
    {
        $program = Program::findOrFail($id);

        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()->route('admin.programs.index');
    }
}
