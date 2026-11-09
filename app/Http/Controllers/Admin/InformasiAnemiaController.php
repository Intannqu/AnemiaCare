<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InformasiAnemiaRequest;
use App\Models\InformasiAnemia;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InformasiAnemiaController extends Controller
{
    public function index(): View
    {
        return view('admin.informasi-anemia', [
            'daftar' => InformasiAnemia::terurut(),
            'kategori' => InformasiAnemia::KATEGORI,
        ]);
    }

    public function store(InformasiAnemiaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['urutan'] ??= ((int) InformasiAnemia::query()->where('kategori', $data['kategori'])->max('urutan')) + 1;

        InformasiAnemia::query()->create($data);

        return redirect()->route('admin.informasi-anemia')->with('status', 'Informasi berhasil ditambahkan.');
    }

    public function update(InformasiAnemiaRequest $request, InformasiAnemia $informasi): RedirectResponse
    {
        $data = $request->validated();

        $data['urutan'] ??= $informasi->urutan;

        $informasi->update($data);

        return redirect()->route('admin.informasi-anemia')->with('status', 'Informasi berhasil diperbarui.');
    }

    public function destroy(InformasiAnemia $informasi): RedirectResponse
    {
        $informasi->delete();

        return redirect()->route('admin.informasi-anemia')->with('status', 'Informasi berhasil dihapus.');
    }
}