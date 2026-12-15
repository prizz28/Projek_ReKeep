<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\ReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'period' => ['required', 'in:all,month,year'],
            'month' => [
                'required_if:period,month',
                'nullable',
                'integer',
                'between:1,12',
            ],
            'year' => [
                'required_if:period,month,year',
                'nullable',
                'integer',
                'min:2000',
                'max:2100',
            ],
        ], [
            'period.required' => 'Silakan pilih periode laporan.',
            'period.in' => 'Pilihan periode tidak valid.',
            'month.required_if' => 'Silakan pilih bulan laporan.',
            'month.integer' => 'Bulan harus berupa angka.',
            'month.between' => 'Bulan harus antara 1 sampai 12.',
            'year.required_if' => 'Silakan pilih tahun laporan.',
            'year.integer' => 'Tahun harus berupa angka.',
            'year.min' => 'Tahun minimal 2000.',
            'year.max' => 'Tahun maksimal 2100.',
        ]);

        $startDate = null;
        $endDate = null;
        $periodLabel = 'Semua_Data';

        if ($validated['period'] === 'month') {
            $date = Carbon::create(
                (int) $validated['year'],
                (int) $validated['month'],
                1
            );

            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();

            $periodLabel = $date->translatedFormat('F_Y');
        } elseif ($validated['period'] === 'year') {
            $date = Carbon::create(
                (int) $validated['year'],
                1,
                1
            );

            $startDate = $date->copy()->startOfYear();
            $endDate = $date->copy()->endOfYear();

            $periodLabel = $date->format('Y');
        }

        $filename = 'Laporan_ReKeep_' . $periodLabel . '.xlsx';

        return Excel::download(
            new ReportExport($startDate, $endDate),
            $filename
        );
    }
}