<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screening;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    private const DISPLAY_LIMIT = 500;

    public function index(): View
    {
        return view('admin.riwayat-pasien', [
            'riwayat' => Screening::query()->latest()->limit(self::DISPLAY_LIMIT)->get(),
        ]);
    }

    public function destroy(Screening $screening): JsonResponse
    {
        $screening->delete();

        return response()->json(['deleted' => 1]);
    }

    public function destroyMany(Request $request): JsonResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'max:'.self::DISPLAY_LIMIT],
            'ids.*' => ['string', 'size:26'],
        ])['ids'];

        return response()->json(['deleted' => Screening::query()->whereKey($ids)->delete()]);
    }
}
