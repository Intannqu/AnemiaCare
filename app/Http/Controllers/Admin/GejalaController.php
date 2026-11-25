<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GejalaRequest;
use App\Models\Gejala;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GejalaController extends Controller
{
    public function index(): View
    {
        return view('admin.data-gejala', [
            'daftar' => Gejala::query()->orderBy('urutan')->orderBy('id')->get(),
        ]);
    }

    public function store(GejalaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $gejala = new Gejala();
        $gejala->forceFill([
            'kode' => $this->kodeUnik($data['nama']),
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            'aktif' => (bool) $data['aktif'],
            'inti' => false,
            'urutan' => ((int) Gejala::query()->max('urutan')) + 1,
        ])->save();

        return redirect()->route('admin.data-gejala')->with('status', 'Data gejala berhasil ditambahkan.');
    }

    public function update(GejalaRequest $request, Gejala $gejala): RedirectResponse
    {
        $data = $request->validated();

        $gejala->forceFill([
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            // Atribut inti dipakai model Naive Bayes, jadi tidak boleh dinonaktifkan.
            'aktif' => $gejala->inti ? true : (bool) $data['aktif'],
        ])->save();

        return redirect()->route('admin.data-gejala')->with('status', 'Data gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala): RedirectResponse
    {
        if ($gejala->inti) {
            return redirect()->route('admin.data-gejala')
                ->withErrors(['gejala' => 'Gejala bawaan model Naive Bayes tidak dapat dihapus.']);
        }

        $gejala->delete();

        return redirect()->route('admin.data-gejala')->with('status', 'Data gejala berhasil dihapus.');
    }

    private function kodeUnik(string $nama): string
    {
        $dasar = Str::slug($nama, '_') ?: 'gejala';
        $kode = $dasar;
        $i = 2;

        while (Gejala::query()->where('kode', $kode)->exists()) {
            $kode = $dasar.'_'.$i++;
        }

        return $kode;
    }
}
