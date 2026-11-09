<?php

use App\Models\NaiveBayesModel;
use App\Models\Screening;
use App\Models\TrainingRecord;
use App\Models\User;
use Database\Seeders\NaiveBayesModelSeeder;
use Database\Seeders\TrainingRecordSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @param  array<string, string>  $overrides
 * @return array<string, string>
 */
function skriningInput(array $overrides = []): array
{
    return [
        'nama' => 'Budi',
        'jenis_kelamin' => 'Laki-laki',
        'tanggal_lahir' => '1990-05-20',
        'kelemahan_kelelahan' => 'Tidak',
        'jantung_berdebar' => 'Tidak',
        'sesak_napas' => 'Tidak',
        'pucat' => 'Tidak',
        'pusing' => 'Tidak',
        'hipotensi' => 'Tidak',
        'perubahan_warna_tinja' => 'Tidak',
        ...$overrides,
    ];
}

beforeEach(function () {
    $this->seed([TrainingRecordSeeder::class, NaiveBayesModelSeeder::class]);
});

it('imports the research dataset and trains an active model from it', function () {
    $model = NaiveBayesModel::query()->where('is_active', true)->sole();

    expect(TrainingRecord::query()->count())->toBe(242)
        ->and(TrainingRecord::query()->where('label', 1)->count())->toBe(123)
        ->and($model->sample_count)->toBe(242)
        ->and($model->parameters['likelihoods'][1]['perubahan_warna_tinja'])->toBeGreaterThan(0.5)
        ->and($model->parameters['likelihoods'][0]['perubahan_warna_tinja'])->toBeLessThan(0.05);
});

it('classifies symptoms as anemia and stores the screening without requiring login', function () {
    $response = $this->post(route('skrining.proses'), skriningInput([
        'pucat' => 'Ya',
        'perubahan_warna_tinja' => 'Ya',
        'kelemahan_kelelahan' => 'Ya',
    ]));

    $screening = Screening::query()->sole();

    $response->assertRedirect(route('hasil.deteksi', $screening));
    expect($screening->hasil)->toBe('anemia')
        ->and($screening->probabilitas_anemia)->toBeGreaterThan(0.9)
        ->and($screening->user_id)->toBeNull();

    $this->get(route('hasil.deteksi', $screening))
        ->assertOk()
        ->assertSee('Kemungkinan Terdapat Gejala Anemia')
        ->assertSee('Budi');
});

it('classifies an adult without symptoms as not anemia', function () {
    $this->post(route('skrining.proses'), skriningInput());

    $screening = Screening::query()->sole();

    expect($screening->hasil)->toBe('tidak_anemia')
        ->and($screening->fitur['usia'])->toBe(1);

    $this->get(route('hasil.deteksi', $screening))->assertSee('Kemungkinan Tidak Terdapat Gejala Anemia');
});

it('encodes age under 15 as 0', function () {
    $this->post(route('skrining.proses'), skriningInput(['tanggal_lahir' => now()->subYears(5)->toDateString()]));

    expect(Screening::query()->sole()->fitur['usia'])->toBe(0);
});

it('rejects invalid screening input', function (array $overrides, string $field) {
    $this->post(route('skrining.proses'), skriningInput($overrides))->assertSessionHasErrors($field);

    expect(Screening::query()->count())->toBe(0);
})->with([
    'nama kosong' => [['nama' => ''], 'nama'],
    'jenis kelamin asing' => [['jenis_kelamin' => 'Lainnya'], 'jenis_kelamin'],
    'tanggal lahir masa depan' => [['tanggal_lahir' => '2999-01-01'], 'tanggal_lahir'],
    'gejala bukan Ya/Tidak' => [['pucat' => 'Mungkin'], 'pucat'],
]);

it('shows a friendly error when no model has been trained', function () {
    NaiveBayesModel::query()->update(['is_active' => false]);

    $this->post(route('skrining.proses'), skriningInput())->assertSessionHasErrors('model');
});

it('keeps admin pages behind login and the admin flag', function () {
    $this->get('/admin/dashboard')->assertRedirect(route('home', ['login' => 1]));

    $this->actingAs(User::factory()->create())->get('/admin/dashboard')->assertForbidden();

    $this->actingAs(User::factory()->admin()->create())->get('/admin/dashboard')->assertOk();
});

it('logs an admin in and rejects wrong credentials', function () {
    $admin = User::factory()->admin()->create(['password' => 'rahasia-123']);

    $this->post(route('login.proses'), ['email' => $admin->email, 'password' => 'salah'])
        ->assertRedirect(route('home', ['login' => 1]))
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('login.proses'), ['email' => $admin->email, 'password' => 'rahasia-123'])
        ->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);
});

it('does not let a regular user log in through the admin form', function () {
    $user = User::factory()->create(['password' => 'rahasia-123']);

    $this->post(route('login.proses'), ['email' => $user->email, 'password' => 'rahasia-123'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('lists screenings for admins and lets them delete one or many', function () {
    $this->post(route('skrining.proses'), skriningInput(['nama' => 'Sari']));
    $this->post(route('skrining.proses'), skriningInput(['nama' => 'Dewi', 'pucat' => 'Ya', 'perubahan_warna_tinja' => 'Ya']));
    $this->post(route('skrining.proses'), skriningInput(['nama' => 'Rina']));

    $admin = User::factory()->admin()->create();
    [$first, $second, $third] = Screening::query()->orderBy('created_at')->orderBy('nama')->get()->all();

    $this->actingAs($admin)->get(route('admin.riwayat'))->assertOk()->assertSee('Sari')->assertSee('Dewi');

    $this->actingAs($admin)->deleteJson(route('admin.riwayat.destroy', $first))->assertOk();
    expect(Screening::query()->count())->toBe(2);

    $this->actingAs($admin)
        ->postJson(route('admin.riwayat.destroy-many'), ['ids' => [$second->id, $third->id]])
        ->assertOk()
        ->assertJson(['deleted' => 2]);
    expect(Screening::query()->count())->toBe(0);
});

it('does not let guests delete screenings', function () {
    $this->post(route('skrining.proses'), skriningInput());

    $this->deleteJson(route('admin.riwayat.destroy', Screening::query()->sole()))->assertUnauthorized();
    expect(Screening::query()->count())->toBe(1);
});

it('shows live totals on the admin dashboard', function () {
    $this->post(route('skrining.proses'), skriningInput());
    $this->post(route('skrining.proses'), skriningInput(['pucat' => 'Ya', 'perubahan_warna_tinja' => 'Ya']));

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('total', 2)
        ->assertViewHas('anemia', 1);
});
