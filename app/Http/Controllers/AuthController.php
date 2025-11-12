<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('siswa')) {
            return redirect()->route('dashboard');
        }

        $pengaturan = Pengaturan::first();
        return view('login', compact('pengaturan'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:regular,mandiri',
        ]);

        if ($request->tipe === 'regular') {
            $request->validate([
                'password' => 'required|string',
            ], [
                'password.required' => 'Password wajib diisi untuk siswa regular.',
            ]);

            $siswa = Siswa::where('tipe', 'regular')
                ->where('password', $request->password)
                ->first();

            if (!$siswa) {
                return back()->withErrors([
                    'password' => 'Password salah atau akun regular tidak ditemukan.'
                ])->withInput();
            }

            session(['siswa' => $siswa]);

            return redirect()->route('dashboard')
                ->with('success', 'Berhasil login sebagai siswa regular.');
        }

        if ($request->tipe === 'mandiri') {
            $request->validate([
                'nis' => 'required|string',
            ], [
                'nis.required' => 'NIS wajib diisi untuk siswa Mandiri.',
            ]);

            $siswa = Siswa::where('tipe', 'mandiri')
                ->where('nis', $request->nis)
                ->first();

            if (!$siswa) {
                return back()->withErrors([
                    'nis' => 'NIS tidak ditemukan atau bukan siswa Mandiri.'
                ])->withInput();
            }

            session(['siswa' => $siswa]);

            return redirect()->route('dashboard')
                ->with('success', 'Berhasil login sebagai siswa Mandiri.');
        }

        return back()->withErrors(['tipe' => 'Tipe login tidak dikenali.']);
    }

    public function logout()
    {
        session()->forget('siswa');

        return redirect()->route('login')
            ->with('success', 'Anda telah logout.');
    }
}
