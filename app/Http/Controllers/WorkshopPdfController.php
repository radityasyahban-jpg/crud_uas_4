<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkshopPdfController extends Controller
{
    public function export()
    {
        $workshops = Workshop::latest()->get();

        $pdf = Pdf::loadView('workshops.pdf', compact('workshops'));

        return $pdf->download('data-workshop.pdf');
    }
}
