<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{

    public function index(): View
    {
        $user = auth()->user();

        $totalMaterials = $user->materials()->count();

        $totalWantedPosts = $user->wantedPosts()->count();

        $totalRequests = $user->materialRequests()->count();

        $totalTransactions = \App\Models\MaterialRequest::where(
            'status',
            'completed'
        )->whereHas('material', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        $totalPoints = $totalTransactions * 10;

        $badges = [
            [
                'name' => 'Pemula',
                'description' => 'Menyelesaikan 1 transaksi.',
                'target' => 1,
                'icon' => '🌱',
            ],
            [
                'name' => 'Peduli',
                'description' => 'Menyelesaikan 5 transaksi.',
                'target' => 5,
                'icon' => '🌿',
            ],
            [
                'name' => 'Pahlawan Reuse',
                'description' => 'Menyelesaikan 10 transaksi.',
                'target' => 10,
                'icon' => '🏆',
            ],
        ];

        foreach ($badges as &$badge) {
            $badge['achieved'] =
                $totalTransactions >= $badge['target'];
        }

        unset($badge);

        return view('user.profile', compact(
            'user',
            'totalMaterials',
            'totalWantedPosts',
            'totalRequests',
            'totalTransactions',
            'totalPoints',
            'badges'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'bio' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')
                ->store('avatars', 'public');

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $newAvatar;
        }

        $user->update($validated);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}