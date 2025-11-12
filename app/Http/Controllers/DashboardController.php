<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = session('siswa');
        if (!$siswa) {
            return redirect()->route('login')->withErrors(['nis' => 'Sesi Anda telah berakhir, silakan login kembali.']);
        }

        $pengaturan = Pengaturan::first();
        $pemilihanList = Pemilihan::with('kandidat')->get();

        $votes = Vote::where('siswa_id', $siswa->id)->pluck('kandidat_id', 'pemilihan_id')->toArray();

        return view('dashboard.user.index', [
            'pengaturan' => $pengaturan,
            'siswa' => $siswa,
            'pemilihanList' => $pemilihanList,
            'votes' => $votes,
        ]);
    }

    public function vote(Request $request)
    {
        $request->validate([
            'pemilihan_id' => 'required|exists:pemilihan,id',
            'kandidat_id' => 'required|exists:kandidat,id',
        ]);

        $siswa = session('siswa');
        if (!$siswa) {
            return redirect()->route('login')->withErrors(['nis' => 'Sesi tidak valid.']);
        }

        $pemilihan = Pemilihan::findOrFail($request->pemilihan_id);

        if (!$pemilihan->isOpen()) {
            return redirect()->route('dashboard')->with('error', 'Waktu pemilihan telah berakhir.');
        }

        try {
            DB::beginTransaction();

            $sudahVote = Vote::where('siswa_id', $siswa->id)
                ->where('pemilihan_id', $pemilihan->id)
                ->lockForUpdate()
                ->exists();

            if ($sudahVote) {
                DB::rollBack();
                return redirect()->route('dashboard')->with('error', 'Anda sudah memilih pada pemilihan ini.');
            }

            Vote::create([
                'siswa_id' => $siswa->id,
                'pemilihan_id' => $pemilihan->id,
                'kandidat_id' => $request->kandidat_id,
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Terima kasih! Suara Anda untuk "' . $pemilihan->nama . '" telah direkam.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan saat menyimpan suara.');
        }
    }
}
