<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AplikasiMobileController extends Controller
{
    public function index(): View
    {
        $aplikasiMobiles = AplikasiMobile::orderByDesc('id_aplikasi')->get();

        return view('aplikasi-mobile.index', compact('aplikasiMobiles'));
    }

    public function create(): View
    {
        return view('aplikasi-mobile.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_aplikasi' => ['required', 'string', 'max:255'],
            'developer' => ['required', 'string', 'max:255'],
            'versi' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('aplikasi_mobile', 'public');
        }

        AplikasiMobile::create($validated);

        return redirect()->route('aplikasi-mobile.index')
            ->with('success', 'Data aplikasi mobile berhasil ditambahkan.');
    }

    public function show(AplikasiMobile $aplikasiMobile): View
    {
        return view('aplikasi-mobile.show', compact('aplikasiMobile'));
    }

    public function edit(AplikasiMobile $aplikasiMobile): View
    {
        return view('aplikasi-mobile.edit', compact('aplikasiMobile'));
    }

    public function update(Request $request, AplikasiMobile $aplikasiMobile): RedirectResponse
    {
        $validated = $request->validate([
            'nama_aplikasi' => ['required', 'string', 'max:255'],
            'developer' => ['required', 'string', 'max:255'],
            'versi' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($aplikasiMobile->gambar && ! str_starts_with($aplikasiMobile->gambar, 'images/')) {
                Storage::disk('public')->delete($aplikasiMobile->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('aplikasi_mobile', 'public');
        } else {
            unset($validated['gambar']);
        }

        $aplikasiMobile->update($validated);

        return redirect()->route('aplikasi-mobile.index')
            ->with('success', 'Data aplikasi mobile berhasil diperbarui.');
    }

    public function destroy(AplikasiMobile $aplikasiMobile): RedirectResponse
    {
        if ($aplikasiMobile->gambar && ! str_starts_with($aplikasiMobile->gambar, 'images/')) {
            Storage::disk('public')->delete($aplikasiMobile->gambar);
        }

        $aplikasiMobile->delete();

        return redirect()->route('aplikasi-mobile.index')
            ->with('success', 'Data aplikasi mobile berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $aplikasiMobiles = AplikasiMobile::orderBy('nama_aplikasi')->get();

        $pdf = Pdf::loadView('aplikasi-mobile.pdf', compact('aplikasiMobiles'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-aplikasi-mobile.pdf');
    }
}
