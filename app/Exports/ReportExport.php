<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Material;
use App\Models\WantedPost;
use App\Models\MaterialRequest;
use App\Models\BarterTransaction;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\Export;

class ReportExport implements Export, WithMultipleSheets
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function sheets(): array
    {
        return [
            new UsersSheet($this->startDate, $this->endDate),
            new MaterialsSheet($this->startDate, $this->endDate),
            new WantedPostsSheet($this->startDate, $this->endDate),
            new RequestsSheet($this->startDate, $this->endDate),
            new CompletedTransactionsSheet($this->startDate, $this->endDate),
        ];
    }
}

abstract class BaseReportSheet implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Terapkan filter periode pada setiap query sheet.
     * Jika tanggal null, semua data akan diambil.
     */
    protected function applyPeriod($query)
    {
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                $this->startDate->copy()->startOfDay(),
                $this->endDate->copy()->endOfDay(),
            ]);
        }

        return $query;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('1:1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '238B70'],
            ],
        ]);

        $sheet->freezePane('A2');

        return [];
    }
}

class UsersSheet extends BaseReportSheet
{
    public function collection(): Collection
    {
        return $this->applyPeriod(
            User::query()->select(
                'id',
                'name',
                'email',
                'phone',
                'address',
                'role',
                'created_at'
            )
        )->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pengguna',
            'Email',
            'Nomor Telepon',
            'Alamat',
            'Role',
            'Tanggal Bergabung',
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone,
            $user->address,
            ucfirst($user->role),
            $user->created_at?->format('d-m-Y H:i'),
        ];
    }

    public function title(): string
    {
        return 'Pengguna';
    }
}

class MaterialsSheet extends BaseReportSheet
{
    public function collection(): Collection
    {
        return $this->applyPeriod(
            Material::with(['user', 'category'])
        )->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Material',
            'Pemilik',
            'Kategori',
            'Jumlah',
            'Satuan',
            'Kondisi',
            'Lokasi',
            'Metode',
            'Harga',
            'Status',
            'Tanggal Dibuat',
        ];
    }

    public function map($material): array
    {
        return [
            $material->id,
            $material->name,
            $material->user?->name ?? '-',
            $material->category?->name ?? '-',
            $material->quantity,
            $material->unit,
            $material->condition,
            $material->location,
            ucfirst($material->method),
            $material->price,
            ucfirst($material->status),
            $material->created_at?->format('d-m-Y H:i'),
        ];
    }

    public function title(): string
    {
        return 'Material';
    }
}

class WantedPostsSheet extends BaseReportSheet
{
    public function collection(): Collection
    {
        return $this->applyPeriod(
            WantedPost::with(['user', 'category'])
        )->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Pemohon',
            'Nama Material Dibutuhkan',
            'Kategori',
            'Deskripsi',
            'Jumlah',
            'Satuan',
            'Lokasi',
            'Status',
            'Tanggal Dibuat',
        ];
    }

    public function map($post): array
    {
        return [
            $post->id,
            $post->user?->name ?? '-',
            $post->material_name,
            $post->category?->name ?? '-',
            $post->description,
            $post->quantity,
            $post->unit,
            $post->location,
            ucfirst($post->status),
            $post->created_at?->format('d-m-Y H:i'),
        ];
    }

    public function title(): string
    {
        return 'Wanted Posts';
    }
}

class RequestsSheet extends BaseReportSheet
{
    public function collection(): Collection
    {
        return $this->applyPeriod(
            MaterialRequest::with(['user', 'material.user'])
        )->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Pemohon',
            'Material',
            'Pemilik Material',
            'Jumlah',
            'Pesan',
            'Status',
            'Tanggal Permintaan',
        ];
    }

    public function map($request): array
    {
        return [
            $request->id,
            $request->user?->name ?? '-',
            $request->material?->name ?? '-',
            $request->material?->user?->name ?? '-',
            $request->quantity,
            $request->message,
            ucfirst($request->status),
            $request->created_at?->format('d-m-Y H:i'),
        ];
    }

    public function title(): string
    {
        return 'Permintaan';
    }
}

class CompletedTransactionsSheet extends BaseReportSheet
{
    public function collection(): Collection
    {
        $requests = $this->applyPeriod(
            MaterialRequest::with(['user', 'material.user'])
                ->where('status', 'completed')
        )->get();

        $barters = $this->applyPeriod(
            BarterTransaction::with([
                'sender',
                'receiver',
                'requestedMaterial',
                'offeredMaterial',
            ])->where('status', 'completed')
        )->get();

        return $requests
            ->concat($barters)
            ->sortBy('created_at')
            ->values();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Jenis Transaksi',
            'Pemohon / Pengirim',
            'Penerima / Pemilik',
            'Material Diminta',
            'Material Ditawarkan',
            'Jumlah',
            'Status',
            'Tanggal Transaksi',
        ];
    }

    public function map($transaction): array
    {
        if ($transaction instanceof MaterialRequest) {
            return [
                $transaction->id,
                'Permintaan Material',
                $transaction->user?->name ?? '-',
                $transaction->material?->user?->name ?? '-',
                $transaction->material?->name ?? '-',
                '-',
                $transaction->quantity,
                'Selesai',
                $transaction->created_at?->format('d-m-Y H:i'),
            ];
        }

        return [
            $transaction->id,
            'Barter',
            $transaction->sender?->name ?? '-',
            $transaction->receiver?->name ?? '-',
            $transaction->requestedMaterial?->name ?? '-',
            $transaction->offeredMaterial?->name ?? '-',
            '-',
            'Selesai',
            $transaction->created_at?->format('d-m-Y H:i'),
        ];
    }

    public function title(): string
    {
        return 'Transaksi Selesai';
    }
}