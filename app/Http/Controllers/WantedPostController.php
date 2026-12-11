<?php

namespace App\Http\Controllers;

use App\Models\WantedPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class WantedPostController extends Controller
{
    /**
     * Display a listing of wanted posts.
     */
    public function index(Request $request)
    {
        $query = WantedPost::with(['user', 'category'])
            ->where('status', 'active');

        // Search berdasarkan nama material
        if ($request->filled('search')) {
            $query->where(
                'material_name',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $wantedPosts = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = \App\Models\Category::all();

        return view('wanted_posts.index', compact(
            'wantedPosts',
            'categories'
        ));
    }

    /**
     * Show the form for creating a new wanted post.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();

        return view('wanted_posts.create', compact('categories'));
    }

    /**
     * Store a newly created wanted post.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],
            'material_name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'quantity' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'unit' => [
                'required',
                'string',
                'max:30',
            ],
            'location' => [
                'required',
                'string',
            ],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'active';

        WantedPost::create($validated);

        return redirect()
            ->route('wanted-posts.index')
            ->with('success', 'Wanted post berhasil dibuat!');
    }

    /**
     * Display the specified wanted post.
     */
    public function show(string $id)
    {
        $wantedPost = WantedPost::with(['user', 'category'])
            ->findOrFail($id);

        return view('wanted_posts.show', compact('wantedPost'));
    }

    /**
     * Show the form for editing the specified wanted post.
     */
    public function edit(string $id)
    {
        $wantedPost = WantedPost::findOrFail($id);

        // Hanya pemilik posting yang boleh mengedit
        abort_unless(
            $wantedPost->user_id === Auth::id(),
            403
        );

        $categories = \App\Models\Category::all();

        return view('wanted_posts.edit', compact(
            'wantedPost',
            'categories'
        ));
    }

    /**
     * Update the specified wanted post.
     */
    public function update(Request $request, string $id)
    {
        $wantedPost = WantedPost::findOrFail($id);

        // Hanya pemilik posting yang boleh mengupdate
        abort_unless(
            $wantedPost->user_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],
            'material_name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'quantity' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'unit' => [
                'required',
                'string',
                'max:30',
            ],
            'location' => [
                'required',
                'string',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'fulfilled', 'closed']),
            ],
        ]);

        $wantedPost->update($validated);

        return redirect()
            ->route('wanted-posts.index')
            ->with('success', 'Wanted post berhasil diperbarui!');
    }

    /**
     * Remove the specified wanted post.
     */
    public function destroy(string $id)
    {
        $wantedPost = WantedPost::findOrFail($id);

        // Hanya pemilik posting yang boleh menghapus
        abort_unless(
            $wantedPost->user_id === Auth::id(),
            403
        );

        $wantedPost->delete();

        return redirect()
            ->route('wanted-posts.index')
            ->with('success', 'Wanted post berhasil dihapus!');
    }
}
