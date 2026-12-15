<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminLaporanController extends Controller
{
    public function index()
    {
        $pertandingans = Pertandingan::orderBy('tanggal', 'asc')->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('pertandingans'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-jadwal-pertandingan.pdf');
    }
}
