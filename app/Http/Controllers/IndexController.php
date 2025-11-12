<?php

namespace App\Http\Controllers;

use App\Models\Pemilihan;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        $pemilihanList = Pemilihan::with('kandidat')->get();

        $pemilihanList->each(function ($p) {
            if ($p->isClosed()) {
                $p->status = "Waktu Pemilihan Telah Berakhir!";
            } elseif ($p->isOpen()) {
                $p->status = "Pemilihan akan ditutup pada " . $p->ditutup_pada->format('d M Y H:i') . " WIB";
            } else {
                $p->status = "Pemilihan akan dibuka pada " . $p->dibuka_pada->format('d M Y H:i') . " WIB";
            }
        });

        return view('index', compact('pengaturan', 'pemilihanList'));
    }
}
