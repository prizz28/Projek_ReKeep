<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialRequest;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;

class MaterialRequestController extends Controller
{
    // CREATE: Form pengajuan permintaan material
    public function create(Material $material)
    {
        abort_unless(
            $material->status === 'available',
            404,
            'Material tidak tersedia.'
        );

        abort_if(
            $material->user_id === auth()->id(),
            403,
            'Kamu tidak dapat meminta material milik sendiri.'
        );

        return view('requests.create', compact('material'));
    }

    // STORE: Menyimpan pengajuan permintaan
    public function store(HttpRequest $httpRequest, Material $material)
    {
        $validated = $httpRequest->validate([
            'quantity' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'message' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        abort_if(
            $material->user_id === auth()->id(),
            403,
            'Kamu tidak dapat meminta material milik sendiri.'
        );

        $materialRequest = DB::transaction(function () use (
            $material,
            $validated
        ) {
            $lockedMaterial = Material::whereKey($material->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedMaterial->status !== 'available' ||
                (float) $validated['quantity'] >
                (float) $lockedMaterial->quantity
            ) {
                return null;
            }

            return MaterialRequest::create([
                'user_id' => auth()->id(),
                'material_id' => $lockedMaterial->id,
                'quantity' => $validated['quantity'],
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);
        });

        if (!$materialRequest) {
            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => 'Jumlah material tidak mencukupi atau material sudah tidak tersedia.',
                ]);
        }

        return redirect()
            ->route('requests.history')
            ->with('success', 'Permintaan material berhasil diajukan.');
    }

    // INCOMING: Permintaan yang masuk kepada pemilik material
    public function incoming()
    {
        $requests = MaterialRequest::with(['user', 'material'])
            ->whereHas('material', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('requests.incoming', compact('requests'));
    }

    // HISTORY: Riwayat permintaan pengguna
    public function history()
    {
        $requests = MaterialRequest::with(['material.user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('requests.history', compact('requests'));
    }

    // APPROVE: Menyetujui permintaan dan mengurangi stok
    public function approve(MaterialRequest $request)
    {
        $approved = DB::transaction(function () use ($request) {

            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pemilik material yang boleh menyetujui
            if ($material->user_id !== auth()->id()) {
                abort(403, 'Kamu tidak memiliki izin menyetujui permintaan ini.');
            }

            // Hanya permintaan pending yang dapat disetujui
            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            // Pastikan material masih tersedia
            if ($material->status !== 'available') {
                return false;
            }

            // Pastikan stok masih mencukupi
            if (
                (float) $lockedRequest->quantity >
                (float) $material->quantity
            ) {
                return false;
            }

            // Kurangi stok ketika permintaan disetujui
            $remainingQuantity = round(
                (float) $material->quantity -
                (float) $lockedRequest->quantity,
                2
            );

            $material->update([
                'quantity' => $remainingQuantity,
                'status' => $remainingQuantity <= 0
                    ? 'completed'
                    : 'available',
            ]);

            // Ubah status permintaan
            $lockedRequest->update([
                'status' => 'approved',
            ]);

            return true;
        });

        if (!$approved) {
            return back()->with(
                'error',
                'Permintaan tidak dapat disetujui. Periksa status dan ketersediaan stok.'
            );
        }

        return back()->with(
            'success',
            'Permintaan berhasil disetujui dan stok material telah dikurangi.'
        );
    }

    // REJECT: Menolak permintaan
    public function reject(MaterialRequest $request)
    {
        $rejected = DB::transaction(function () use ($request) {

            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($material->user_id !== auth()->id()) {
                abort(403, 'Kamu tidak memiliki izin menolak permintaan ini.');
            }

            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            $lockedRequest->update([
                'status' => 'rejected',
            ]);

            return true;
        });

        if (!$rejected) {
            return back()->with(
                'error',
                'Hanya permintaan pending yang dapat ditolak.'
            );
        }

        return back()->with(
            'success',
            'Permintaan material berhasil ditolak.'
        );
    }

    // CANCEL: Membatalkan permintaan dan mengembalikan stok jika sudah approved
    public function cancel(MaterialRequest $request)
    {
        $cancelled = DB::transaction(function () use ($request) {

            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pemohon yang boleh membatalkan
            if ($lockedRequest->user_id !== auth()->id()) {
                abort(403, 'Kamu tidak memiliki izin membatalkan permintaan ini.');
            }

            // Permintaan completed, rejected, atau cancelled tidak dapat dibatalkan
            if (!in_array(
                $lockedRequest->status,
                ['pending', 'approved'],
                true
            )) {
                return false;
            }

            // Jika sudah approved, kembalikan stok
            if ($lockedRequest->status === 'approved') {

                $restoredQuantity = round(
                    (float) $material->quantity +
                    (float) $lockedRequest->quantity,
                    2
                );

                $material->update([
                    'quantity' => $restoredQuantity,
                    'status' => 'available',
                ]);
            }

            // Ubah status menjadi cancelled
            $lockedRequest->update([
                'status' => 'cancelled',
            ]);

            return true;
        });

        if (!$cancelled) {
            return back()->with(
                'error',
                'Permintaan tidak dapat dibatalkan karena sudah diproses lebih lanjut.'
            );
        }

        return back()->with(
            'success',
            'Permintaan berhasil dibatalkan. Jika sebelumnya disetujui, stok telah dikembalikan.'
        );
    }

    // COMPLETE: Mengonfirmasi penyerahan barang
    public function complete(MaterialRequest $request)
    {
        $completed = DB::transaction(function () use ($request) {

            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pemilik material yang dapat mengonfirmasi
            if ($material->user_id !== auth()->id()) {
                abort(403, 'Hanya pemilik material yang dapat mengonfirmasi penyerahan.');
            }

            // Hanya permintaan approved yang dapat diselesaikan
            if ($lockedRequest->status !== 'approved') {
                return false;
            }

            // Stok tidak dikurangi lagi di sini.
            // Stok sudah dikurangi ketika approve.

            $lockedRequest->update([
                'status' => 'completed',
            ]);

            return true;
        });

        if (!$completed) {
            return back()->with(
                'error',
                'Permintaan tidak dapat diselesaikan karena statusnya bukan approved.'
            );
        }

        return back()->with(
            'success',
            'Penyerahan material berhasil dikonfirmasi.'
        );
    }
}
