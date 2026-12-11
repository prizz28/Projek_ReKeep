<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    // INDEX: Menampilkan daftar material
    public function index(Request $request)
    {
        $query = Material::with(['category', 'user'])
            ->where('status', 'available');

        // Pencarian berdasarkan nama material
        if ($request->filled('search')) {
            $query->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter lokasi
        if ($request->filled('location')) {
            $query->where(
                'location',
                'like',
                '%' . $request->location . '%'
            );
        }

        // Filter metode
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        $materials = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();

        return view(
            'materials.index',
            compact('materials', 'categories')
        );
    }

    // SHOW: Detail material
    public function show(Material $material)
    {
        $material->load(['category', 'user']);

        return view('materials.show', compact('material'));
    }

    // CREATE: Form tambah material
    public function create()
    {
        $categories = Category::all();

        return view('materials.create', compact('categories'));
    }

    // STORE: Menyimpan material baru
    public function store(Request $request)
    {
        $validated = $this->validateMaterial($request);

        $data = $validated;

        // Normalisasi metode
        if ($data['method'] === 'free') {
            $data['price'] = 0;
            $data['barter_description'] = null;
        } elseif ($data['method'] === 'barter') {
            $data['price'] = null;
        }

        // Upload gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('materials', 'public');
        }

        $data['user_id'] = auth()->id();
        $data['status'] = 'available';

        Material::create($data);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material berhasil ditambahkan.');
    }

    // EDIT: Form edit material
    public function edit(Material $material)
    {
        abort_unless(
            $material->user_id === auth()->id(),
            403,
            'Kamu tidak memiliki izin untuk mengedit material ini.'
        );

        $categories = Category::all();

        return view(
            'materials.edit',
            compact('material', 'categories')
        );
    }

    // UPDATE: Memperbarui material
    public function update(Request $request, Material $material)
    {
        abort_unless(
            $material->user_id === auth()->id(),
            403,
            'Kamu tidak memiliki izin untuk memperbarui material ini.'
        );

        $validated = $this->validateMaterial($request);

        $data = $validated;

        // Normalisasi metode
        if ($data['method'] === 'free') {
            $data['price'] = 0;
            $data['barter_description'] = null;
        } elseif ($data['method'] === 'barter') {
            $data['price'] = null;
        }

        // Upload gambar baru
        if ($request->hasFile('image')) {
            if ($material->image) {
                Storage::disk('public')->delete($material->image);
            }

            $data['image'] = $request->file('image')
                ->store('materials', 'public');
        }

        $material->update($data);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material berhasil diperbarui.');
    }

    // DESTROY: Menghapus material
    public function destroy(Material $material)
    {
        abort_unless(
            $material->user_id === auth()->id(),
            403,
            'Kamu tidak memiliki izin untuk menghapus material ini.'
        );

        if ($material->image) {
            Storage::disk('public')->delete($material->image);
        }

        $material->delete();

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material berhasil dihapus.');
    }

    // VALIDASI MATERIAL
    private function validateMaterial(Request $request): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'quantity' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'unit' => [
                'required',
                'string',
                'max:50',
            ],

            'condition' => [
                'required',
                Rule::in(['good', 'fair', 'poor']),
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],

            'method' => [
                'required',
                Rule::in(['free', 'barter', 'paid']),
            ],

            'price' => [
                'nullable',
                'numeric',
                'min:0',
                Rule::requiredIf($request->input('method') === 'paid'),
                Rule::prohibitedIf(
                    $request->input('method') === 'barter'
                ),
            ],

            'barter_description' => [
                'nullable',
                'string',
                Rule::requiredIf(
                    $request->input('method') === 'barter'
                ),
                Rule::prohibitedIf(
                    in_array(
                        $request->input('method'),
                        ['free', 'paid'],
                        true
                    )
                ),
            ],
        ]);
    }
}
