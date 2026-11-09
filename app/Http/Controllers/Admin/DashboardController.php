<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screening;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const MONTH_LABELS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function __invoke(): View
    {
        $total = Screening::query()->count();
        $anemia = Screening::query()->where('hasil', Screening::HASIL_ANEMIA)->count();

        return view('admin.dashboard', [
            'total' => $total,
            'anemia' => $anemia,
            'tidakAnemia' => $total - $anemia,
            'persenAnemia' => $total > 0 ? round($anemia / $total * 100, 2) : 0,
            'persenTidakAnemia' => $total > 0 ? round(($total - $anemia) / $total * 100, 2) : 0,
            'bulanan' => $this->monthlyCounts(),
        ]);
    }

    /**
     * Jumlah skrining per bulan pada tahun berjalan (Jan sampai bulan ini).
     *
     * @return list<array{label: string, jumlah: int}>
     */
    private function monthlyCounts(): array
    {
        $counts = Screening::query()
            ->whereYear('created_at', now()->year)
            ->get(['created_at'])
            ->countBy(fn (Screening $screening): int => (int) $screening->created_at->format('n'));

        return collect(range(1, now()->month))
            ->map(fn (int $month): array => [
                'label' => self::MONTH_LABELS[$month - 1],
                'jumlah' => (int) ($counts[$month] ?? 0),
            ])
            ->all();
    }
}
