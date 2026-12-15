<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
use App\Models\PesanKontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $jumlahAplikasi = AplikasiMobile::count();
        $jumlahDeveloper = AplikasiMobile::query()->distinct()->count('developer');

        return view('home', compact('jumlahAplikasi', 'jumlahDeveloper'));
    }

    public function catalog(): View
    {
        $aplikasiMobiles = AplikasiMobile::orderBy('nama_aplikasi')->paginate(6);

        return view('aplikasi', compact('aplikasiMobiles'));
    }

    public function show(AplikasiMobile $aplikasiMobile): View
    {
        return view('home-detail', compact('aplikasiMobile'));
    }

    public function about(): View
    {
        $jumlahAplikasi = AplikasiMobile::count();
        $jumlahDeveloper = AplikasiMobile::query()->distinct()->count('developer');

        return view('about', compact('jumlahAplikasi', 'jumlahDeveloper'));
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subjek' => ['required', 'string', 'max:255'],
            'pesan' => ['required', 'string'],
        ]);

        PesanKontak::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi kami.');
    }
}
