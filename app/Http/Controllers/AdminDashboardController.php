<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $jumlahPertandingan = Pertandingan::count();

        return view('admin.dashboard', compact('jumlahPertandingan'));
    }
}
