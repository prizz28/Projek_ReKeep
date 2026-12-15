<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialRequest;
use App\Models\BarterTransaction;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;

class MaterialRequestController extends Controller
{
    // CREATE: Form pengajuan permintaan material
    public function create(Material $material)
    {
        abort_unless(
            $material->status === 'available' &&
            (float) $material->quantity > 0,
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
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_if(
            $material->user_id === auth()->id(),
            403,
            'Kamu tidak dapat meminta material milik sendiri.'
        );

        $materialRequest = DB::transaction(function () use ($material, $validated) {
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

        // Penawaran barter yang masuk
        $incomingBarters = BarterTransaction::with([
            'sender',
            'requestedMaterial',
            'offeredMaterial',
        ])
            ->where('receiver_id', auth()->id())
            ->latest()
            ->get();

        // Penawaran barter yang dikirim
        $outgoingBarters = BarterTransaction::with([
            'receiver',
            'requestedMaterial',
            'offeredMaterial',
        ])
            ->where('sender_id', auth()->id())
            ->latest()
            ->get();

        return view('requests.history', compact(
            'requests',
            'incomingBarters',
            'outgoingBarters'
        ));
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

            abort_if(
                $material->user_id !== auth()->id(),
                403,
                'Kamu tidak memiliki izin menyetujui permintaan ini.'
            );

            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            if (
                $material->status !== 'available' ||
                (float) $lockedRequest->quantity >
                (float) $material->quantity
            ) {
                return false;
            }

            $remainingQuantity = round(
                (float) $material->quantity -
                (float) $lockedRequest->quantity,
                2
            );

            $material->update([
                'quantity' => $remainingQuantity,
            ]);

            $lockedRequest->update([
                'status' => 'approved',
            ]);

            $this->syncMaterialStatus($material);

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

            abort_if(
                $material->user_id !== auth()->id(),
                403,
                'Kamu tidak memiliki izin menolak permintaan ini.'
            );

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

    // CANCEL: Membatalkan permintaan
    public function cancel(MaterialRequest $request)
    {
        $cancelled = DB::transaction(function () use ($request) {
            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $lockedRequest->user_id !== auth()->id(),
                403,
                'Kamu tidak memiliki izin membatalkan permintaan ini.'
            );

            if (
                !in_array($lockedRequest->status, ['pending', 'approved'], true) ||
                (
                    $lockedRequest->status === 'approved' &&
                    $lockedRequest->handed_over_at !== null
                )
            ) {
                return false;
            }

            if ($lockedRequest->status === 'approved') {
                $material->update([
                    'quantity' => round(
                        (float) $material->quantity +
                        (float) $lockedRequest->quantity,
                        2
                    ),
                ]);
            }

            $lockedRequest->update([
                'status' => 'cancelled',
            ]);

            $this->syncMaterialStatus($material);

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

    // COMPLETE: Pemilik mengonfirmasi penyerahan material
    public function complete(MaterialRequest $request)
    {
        $handedOver = DB::transaction(function () use ($request) {
            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $material->user_id !== auth()->id(),
                403,
                'Hanya pemilik material yang dapat mengonfirmasi penyerahan.'
            );

            if (
                $lockedRequest->status !== 'approved' ||
                $lockedRequest->handed_over_at !== null
            ) {
                return false;
            }

            $lockedRequest->update([
                'handed_over_at' => now(),
            ]);

            return true;
        });

        if (!$handedOver) {
            return back()->with(
                'error',
                'Penyerahan tidak dapat dikonfirmasi. Periksa status permintaan.'
            );
        }

        return back()->with(
            'success',
            'Penyerahan berhasil dikonfirmasi. Menunggu pengaju mengonfirmasi penerimaan.'
        );
    }

    // CONFIRM RECEIVED: Pengaju mengonfirmasi penerimaan material
    public function confirmReceived(MaterialRequest $request)
    {
        $received = DB::transaction(function () use ($request) {
            $material = Material::whereKey($request->material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = MaterialRequest::whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $lockedRequest->user_id !== auth()->id(),
                403,
                'Kamu tidak memiliki izin mengonfirmasi penerimaan ini.'
            );

            if (
                $lockedRequest->status !== 'approved' ||
                $lockedRequest->handed_over_at === null ||
                $lockedRequest->received_at !== null
            ) {
                return false;
            }

            $lockedRequest->update([
                'received_at' => now(),
                'status' => 'completed',
            ]);

            $this->syncMaterialStatus($material);

            return true;
        });

        if (!$received) {
            return back()->with(
                'error',
                'Penerimaan belum dapat dikonfirmasi. Pastikan pemilik sudah mengonfirmasi penyerahan.'
            );
        }

        return back()->with(
            'success',
            'Penerimaan material berhasil dikonfirmasi. Transaksi telah selesai.'
        );
    }

    // Menyesuaikan status material berdasarkan stok dan permintaan aktif
    private function syncMaterialStatus(Material $material): void
    {
        if ((float) $material->quantity > 0) {
            $status = 'available';
        } elseif (
            MaterialRequest::where('material_id', $material->id)
                ->where('status', 'approved')
                ->exists()
        ) {
            $status = 'reserved';
        } else {
            $status = 'completed';
        }

        $material->update([
            'status' => $status,
        ]);
    }
}
