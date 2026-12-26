<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ManagementExport;
use App\ManagementReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function __invoke(string $resource, string $format): BinaryFileResponse|Response
    {
        $report = ManagementReport::forResource($resource);
        $exportedAt = now();
        $filename = 'data-'.($resource === 'polis' ? 'poli' : $resource).'-'.$exportedAt->format('Y-m-d-His');

        if ($format === 'excel') {
            return Excel::download(new ManagementExport($report), $filename.'.xlsx');
        }

        return Pdf::loadView('admin.partials.export-pdf', compact('report', 'exportedAt'))
            ->setPaper('a4', count($report->headings) > 5 ? 'landscape' : 'portrait')
            ->download($filename.'.pdf');
    }
}
