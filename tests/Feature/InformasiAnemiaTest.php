<?php

use App\Models\InformasiAnemia;
use App\Models\User;
use Database\Seeders\InformasiAnemiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function dataInformasi(array $overrides = []): array
{
    return [
        'kategori' => 'penyebab',
        'judul' => 'Kekurangan zat besi',
        'deskripsi' => 'Asupan zat besi yang kurang dapat menyebabkan anemia.',
        'ikon' => '',
        'urutan' => '',
        'aktif' => '1',
        ...$overrides,
    ];
}

it('seeds the default information and does not overwrite admin edits when run again', function () {
    $this->seed(InformasiAnemiaSeeder::class);

    expect(InformasiAnemia::query()->count())->toBe(8);

    InformasiAnemia::query()->where('judul', 'Pendarahan')->update(['deskripsi' => 'Diedit admin']);
    $this->seed(InformasiAnemiaSeeder::class);

    expect(InformasiAnemia::query()->count())->toBe(8)
        ->and(InformasiAnemia::query()->where('judul', 'Pendarahan')->value('deskripsi'))->toBe('Diedit admin');
});

it('shows active information on the home page and hides inactive ones', function () {
    InformasiAnemia::factory()->create(['kategori' => 'penyebab', 'judul' => 'Penyebab Tampil']);
    InformasiAnemia::factory()->tersembunyi()->create(['kategori' => 'penyebab', 'judul' => 'Penyebab Tersembunyi']);
    InformasiAnemia::factory()->create(['kategori' => 'pencegahan', 'judul' => 'Pencegahan Tampil', 'ikon' => '🥗']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Penyebab Tampil')
        ->assertSee('Pencegahan Tampil')
        ->assertDontSee('Penyebab Tersembunyi');
});

it('shows the seeded content on the home page', function () {
    $this->seed(InformasiAnemiaSeeder::class);

    $this->get('/')
        ->assertOk()
        ->assertSee('Apa itu Anemia?')
        ->assertSee('Kerusakan Sel Darah Merah')
        ->assertSee('Konsumsi Tablet Tambah Darah');
});

it('still renders the home page when there is no information yet', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('Apa Sih Penyebab Anemia?')
        ->assertDontSee('Bagaimana Cara Mencegah Anemia?');
});

it('shows an extra section only when there is other information', function () {
    $this->get('/')->assertDontSee('Informasi Lainnya');

    InformasiAnemia::factory()->create(['kategori' => 'lainnya', 'judul' => 'Penanganan Anemia']);

    $this->get('/')->assertSee('Informasi Lainnya')->assertSee('Penanganan Anemia');
});

it('escapes HTML typed into the information so it cannot run in visitors browsers', function () {
    InformasiAnemia::factory()->create(['kategori' => 'pengertian', 'judul' => '<script>alert(1)</script>']);

    $this->get('/')->assertOk()->assertDontSee('<script>alert(1)</script>', false);
});

it('keeps the information pages behind admin login', function () {
    $this->get(route('admin.informasi-anemia'))->assertRedirect(route('home', ['login' => 1]));
    $this->post(route('admin.informasi-anemia.store'), dataInformasi())->assertRedirect(route('home', ['login' => 1]));

    $this->actingAs(User::factory()->create())->get(route('admin.informasi-anemia'))->assertForbidden();
    $this->actingAs(User::factory()->create())->post(route('admin.informasi-anemia.store'), dataInformasi())->assertForbidden();

    expect(InformasiAnemia::query()->count())->toBe(0);
});

it('lets an admin see, add, edit and delete information', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.informasi-anemia'))->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.informasi-anemia.store'), dataInformasi())
        ->assertRedirect(route('admin.informasi-anemia'))
        ->assertSessionHas('status');

    $informasi = InformasiAnemia::query()->sole();
    expect($informasi->judul)->toBe('Kekurangan zat besi')->and($informasi->aktif)->toBeTrue();

    $this->actingAs($admin)
        ->put(route('admin.informasi-anemia.update', $informasi), dataInformasi(['judul' => 'Judul baru', 'aktif' => '0']))
        ->assertRedirect(route('admin.informasi-anemia'));

    expect($informasi->refresh()->judul)->toBe('Judul baru')->and($informasi->aktif)->toBeFalse();

    $this->actingAs($admin)->get(route('admin.informasi-anemia'))->assertSee('Judul baru');

    $this->actingAs($admin)->delete(route('admin.informasi-anemia.destroy', $informasi))->assertRedirect();

    expect(InformasiAnemia::query()->count())->toBe(0);
});

it('numbers new information after the last one in the same category when no order is given', function () {
    InformasiAnemia::factory()->create(['kategori' => 'penyebab', 'urutan' => 1]);
    InformasiAnemia::factory()->create(['kategori' => 'penyebab', 'urutan' => 5]);
    InformasiAnemia::factory()->create(['kategori' => 'pencegahan', 'urutan' => 9]);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.informasi-anemia.store'), dataInformasi(['kategori' => 'penyebab']));

    expect(InformasiAnemia::query()->latest('id')->first()->urutan)->toBe(6);
});

it('orders information by category, then order, on the home page', function () {
    InformasiAnemia::factory()->create(['kategori' => 'penyebab', 'judul' => 'Penyebab Kedua', 'urutan' => 2]);
    InformasiAnemia::factory()->create(['kategori' => 'penyebab', 'judul' => 'Penyebab Pertama', 'urutan' => 1]);

    $this->get('/')->assertSeeInOrder(['Penyebab Pertama', 'Penyebab Kedua']);
});

it('rejects invalid information', function (array $overrides, string $field) {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.informasi-anemia.store'), dataInformasi($overrides))
        ->assertSessionHasErrors($field);

    expect(InformasiAnemia::query()->count())->toBe(0);
})->with([
    'judul kosong' => [['judul' => ''], 'judul'],
    'judul terlalu panjang' => [['judul' => str_repeat('a', 151)], 'judul'],
    'deskripsi kosong' => [['deskripsi' => ''], 'deskripsi'],
    'kategori asing' => [['kategori' => 'rahasia'], 'kategori'],
    'urutan bukan angka' => [['urutan' => 'abc'], 'urutan'],
]);