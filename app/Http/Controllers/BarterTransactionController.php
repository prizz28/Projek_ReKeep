<?php

namespace App\Http\Controllers;

use App\Models\BarterTransaction;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarterTransactionController extends Controller
{
    /**
     * Halaman barter lama diarahkan ke Riwayat Permintaan.
     */
    public function index()
    {
        return redirect()->route('requests.history');
    }

    /**
     * Form untuk memilih material yang akan ditawarkan.
     */
    public function create(Material $material)
    {
        if ($material->user_id === Auth::id()) {
            return redirect()
                ->route('materials.show', $material->id)
                ->with('error', 'Kamu tidak bisa mengajukan barter untuk material sendiri.');
        }

        if (
            $material->method !== 'barter' ||
            $material->status !== 'available'
        ) {
            return redirect()
                ->route('materials.show', $material->id)
                ->with('error', 'Material ini tidak tersedia untuk barter.');
        }

        $myMaterials = Material::where('user_id', Auth::id())
            ->where('method', 'barter')
            ->where('status', 'available')
            ->where('quantity', '>', 0)
            ->with('category')
            ->get();

        return view('barter.create', compact('material', 'myMaterials'));
    }

    /**
     * Mengirim penawaran barter.
     */
    public function store(Request $request, Material $material)
    {
        $validated = $request->validate([
            'offered_material_id' => ['required', 'integer', 'exists:materials,id'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $offeredMaterial = Material::findOrFail(
            $validated['offered_material_id']
        );

        if ($material->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa barter dengan material milik sendiri.');
        }

        if (
            $material->method !== 'barter' ||
            $material->status !== 'available'
        ) {
            return back()->with('error', 'Material yang diminta tidak tersedia untuk barter.');
        }

        if ($offeredMaterial->user_id !== Auth::id()) {
            return back()->with('error', 'Material yang kamu tawarkan bukan milikmu.');
        }

        if (
            $offeredMaterial->method !== 'barter' ||
            $offeredMaterial->status !== 'available' ||
            (float) $offeredMaterial->quantity <= 0
        ) {
            return back()->with('error', 'Material yang kamu tawarkan tidak tersedia untuk barter.');
        }

        if ($offeredMaterial->id === $material->id) {
            return back()->with('error', 'Kamu tidak bisa menawarkan material yang sama.');
        }

        $existingOffer = BarterTransaction::where('sender_id', Auth::id())
            ->where('requested_material_id', $material->id)
            ->where('offered_material_id', $offeredMaterial->id)
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($existingOffer) {
            return back()->with('error', 'Penawaran barter untuk material ini sudah ada.');
        }

        BarterTransaction::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $material->user_id,
            'requested_material_id' => $material->id,
            'offered_material_id' => $offeredMaterial->id,
            'status' => 'pending',
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()
            ->route('requests.history')
            ->with('success', 'Penawaran barter berhasil dikirim.');
    }

    /**
     * Pemilik material menerima penawaran.
     */
    public function accept(BarterTransaction $barter)
    {
        if ($barter->receiver_id !== Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses untuk menerima penawaran ini.');
        }

        DB::transaction(function () use ($barter) {
            $barter = BarterTransaction::whereKey($barter->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barter->status !== 'pending') {
                abort(422, 'Penawaran ini tidak lagi berstatus pending.');
            }

            $requestedMaterial = Material::whereKey($barter->requested_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $offeredMaterial = Material::whereKey($barter->offered_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $requestedMaterial->status !== 'available' ||
                $offeredMaterial->status !== 'available'
            ) {
                abort(422, 'Salah satu material sudah tidak tersedia.');
            }

            if (
                $requestedMaterial->user_id !== $barter->receiver_id ||
                $offeredMaterial->user_id !== $barter->sender_id
            ) {
                abort(422, 'Kepemilikan material tidak sesuai dengan penawaran.');
            }

            $requestedMaterial->update([
                'status' => 'reserved',
            ]);

            $offeredMaterial->update([
                'status' => 'reserved',
            ]);

            $barter->update([
                'status' => 'accepted',
            ]);
        });

        return redirect()
            ->route('requests.history')
            ->with('success', 'Penawaran diterima. Kedua material telah dicadangkan.');
    }

    /**
     * Pemilik material menolak penawaran.
     */
    public function reject(BarterTransaction $barter)
    {
        if ($barter->receiver_id !== Auth::id()) {
            abort(403);
        }

        if ($barter->status !== 'pending') {
            return redirect()
                ->route('requests.history')
                ->with('error', 'Penawaran ini tidak dapat ditolak lagi.');
        }

        $barter->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('requests.history')
            ->with('success', 'Penawaran barter ditolak.');
    }

    /**
     * Pengirim membatalkan penawaran yang masih pending.
     */
    public function cancel(BarterTransaction $barter)
    {
        if ($barter->sender_id !== Auth::id()) {
            abort(403);
        }

        if ($barter->status !== 'pending') {
            return redirect()
                ->route('requests.history')
                ->with('error', 'Hanya penawaran pending yang dapat dibatalkan.');
        }

        $barter->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('requests.history')
            ->with('success', 'Penawaran barter dibatalkan.');
    }

    /**
     * Menyelesaikan barter yang sudah diterima.
     */

    public function complete(BarterTransaction $barter)
    {
        if (
            !in_array(auth()->id(), [
                $barter->sender_id,
                $barter->receiver_id,
            ])
        ) {
            abort(403);
        }

        DB::transaction(function () use ($barter) {
            $barter = BarterTransaction::whereKey($barter->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barter->status !== 'accepted') {
                abort(400, 'Transaksi barter belum diterima atau sudah selesai.');
            }

            $requestedMaterial = Material::whereKey(
                $barter->requested_material_id
            )->lockForUpdate()->firstOrFail();

            $offeredMaterial = Material::whereKey(
                $barter->offered_material_id
            )->lockForUpdate()->firstOrFail();

            // Pastikan kedua material masih dimiliki pihak yang benar.
            if (
                $requestedMaterial->user_id != $barter->receiver_id ||
                $offeredMaterial->user_id != $barter->sender_id
            ) {
                abort(400, 'Kepemilikan material tidak sesuai dengan transaksi.');
            }

            // Tukar kepemilikan material.
            $requestedMaterial->update([
                'user_id' => $barter->sender_id,
                'status' => 'completed',
            ]);

            $offeredMaterial->update([
                'user_id' => $barter->receiver_id,
                'status' => 'completed',
            ]);

            // Selesaikan transaksi barter.
            $barter->update([
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('barter.index')
            ->with('success', 'Transaksi barter berhasil diselesaikan!');
    }

}
