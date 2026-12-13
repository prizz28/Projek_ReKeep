<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\WantedPost;
use App\Models\MaterialRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Jumlah material milik pengguna
        $totalMaterials = Material::where('user_id', $user->id)->count();

        // Jumlah wanted post milik pengguna
        $totalWantedPosts = WantedPost::where('user_id', $user->id)->count();

        // Jumlah permintaan yang diajukan pengguna
        $totalRequests = MaterialRequest::where('user_id', $user->id)->count();

        // Jumlah permintaan masuk pada material milik pengguna
        $incomingRequests = MaterialRequest::whereHas('material', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        return view('user.dashboard', compact(
            'user',
            'totalMaterials',
            'totalWantedPosts',
            'totalRequests',
            'incomingRequests'
        ));
    }
}
