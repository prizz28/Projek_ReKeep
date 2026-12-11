<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialRequest;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total data
        $totalUsers = User::count();

        $totalCategories = Category::count();

        $totalMaterials = Material::count();

        $totalAvailableMaterials = Material::where('status', 'available')->count();

        $totalRequests = MaterialRequest::count();

        // Mengambil 5 material terbaru
        $latestMaterials = Material::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        // Mengambil 5 permintaan terbaru
        $latestRequests = MaterialRequest::with(['user', 'material'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCategories',
            'totalMaterials',
            'totalAvailableMaterials',
            'totalRequests',
            'latestMaterials',
            'latestRequests'
        ));
    }
}
