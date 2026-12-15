<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function materials()
    {
        $materials = Material::with(['user', 'category'])
            ->latest()
            ->get();

        $totalMaterials = $materials->count();

        $pdf = Pdf::loadView('admin.reports.materials', compact(
            'materials',
            'totalMaterials'
        ));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-material-rekeep-' . now()->format('Ymd') . '.pdf'
        );
    }
}
