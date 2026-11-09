<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkriningRequest;
use App\Models\Screening;
use App\Services\AnemiaClassifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use RuntimeException;

class SkriningController extends Controller
{
    public function create(): View
    {
        return view('skrining');
    }

    /**
     * Klasifikasikan gejala dengan model Naive Bayes aktif lalu simpan ke riwayat.
     */
    public function store(StoreSkriningRequest $request, AnemiaClassifier $classifier): RedirectResponse
    {
        $input = $request->validated();
        $birthDate = Carbon::parse($input['tanggal_lahir']);

        try {
            $model = $classifier->activeModel();
        } catch (RuntimeException) {
            return back()->withInput()->withErrors([
                'model' => 'Sistem deteksi belum siap digunakan. Silakan hubungi administrator.',
            ]);
        }

        $features = $classifier->featuresFromInput($input, $birthDate);
        $result = $classifier->classify($features, $model);

        $screening = Screening::query()->create([
            'user_id' => $request->user()?->id,
            'naive_bayes_model_id' => $model->id,
            'nama' => $input['nama'],
            'jenis_kelamin' => $input['jenis_kelamin'],
            'tanggal_lahir' => $birthDate,
            'usia' => $classifier->ageInYears($birthDate),
            'fitur' => $features,
            ...$result,
        ]);

        return redirect()->route('hasil.deteksi', $screening);
    }

    public function show(Screening $screening): View
    {
        return view('hasil-deteksi', ['screening' => $screening]);
    }
}
