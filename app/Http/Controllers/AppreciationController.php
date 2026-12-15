<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MaterialRequest;

class AppreciationController extends Controller
{
    // LEADERBOARD
    public function leaderboard()
    {
        $leaderboard = User::query()
            ->leftJoin('materials', 'materials.user_id', '=', 'users.id')
            ->leftJoin('material_requests', function ($join) {
                $join->on(
                    'material_requests.material_id',
                    '=',
                    'materials.id'
                )->where('material_requests.status', '=', 'completed');
            })
            ->where('users.role', 'user')
            ->select(
                'users.id',
                'users.name',
                'users.avatar'
            )
            ->selectRaw(
                'COUNT(material_requests.id) as completed_transactions'
            )
            ->selectRaw(
                'COUNT(material_requests.id) * 10 as points'
            )
            ->groupBy(
                'users.id',
                'users.name',
                'users.avatar'
            )
            ->havingRaw('COUNT(material_requests.id) > 0')
            ->orderByDesc('points')
            ->orderBy('users.name')
            ->get();

        return view('appreciation.leaderboard', compact('leaderboard'));
    }

    // BADGE PENGGUNA
    public function badges()
    {
        $user = auth()->user();

        $totalTransactions = MaterialRequest::where('status', 'completed')
            ->whereHas('material', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->count();

        $totalPoints = $totalTransactions * 10;

        $badges = [
            [
                'name' => 'Pemula',
                'description' => 'Menyelesaikan 1 transaksi.',
                'target' => 1,
            ],
            [
                'name' => 'Peduli',
                'description' => 'Menyelesaikan 5 transaksi.',
                'target' => 5,
            ],
            [
                'name' => 'Pahlawan Reuse',
                'description' => 'Menyelesaikan 10 transaksi.',
                'target' => 10,
            ],
        ];

        foreach ($badges as &$badge) {
            $badge['achieved'] =
                $totalTransactions >= $badge['target'];
        }

        unset($badge);

        return view('appreciation.badges', compact(
            'user',
            'totalTransactions',
            'totalPoints',
            'badges'
        ));
    }
}
