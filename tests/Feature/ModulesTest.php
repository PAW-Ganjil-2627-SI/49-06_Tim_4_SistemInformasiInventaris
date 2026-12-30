<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Rak;
use App\Models\User;
use App\Models\VehicleAsset;
use App\Models\Vendor;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_all_module_links(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee(route('rak.index'))
            ->assertSee(route('barang.index'))
            ->assertSee(route('vendor.index'))
            ->assertSee(route('vehicle_asset.daftar_kendaraan'));
    }

    public function test_rak_crud_and_role_permissions(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($staff)->get('/rak')->assertOk();
        $this->actingAs($staff)->get('/rak/create')->assertOk();

        $this->actingAs($staff)->post('/rak', [
            'kode_rak' => 'R-01',
            'zona' => 'A',
            'status' => 'Tersedia',
        ])->assertRedirect(route('rak.index'));

        $rak = Rak::firstOrFail();

        $this->actingAs($staff)->get("/rak/{$rak->id}/edit")->assertOk();
        $this->actingAs($staff)->put("/rak/{$rak->id}", [
            'kode_rak' => 'R-01',
            'zona' => 'B',
            'status' => 'Terisi',
        ])->assertRedirect(route('rak.index'));

        $this->actingAs($staff)->delete("/rak/{$rak->id}")->assertForbidden();

        $this->actingAs($admin)->delete("/rak/{$rak->id}")->assertRedirect(route('rak.index'));
        $this->assertDatabaseCount('rak', 0);
    }

    public function test_barang_crud_and_role_permissions(): void
    {
        $staff = User::factory()->create(['role' => 'petugas']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($staff)->get('/barang')->assertOk();
        $this->actingAs($staff)->get('/barang/create')->assertOk();

        $this->actingAs($staff)->post('/barang', [
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Scanner Barcode',
            'kategori' => 'Elektronik',
            'satuan' => 'Unit',
            'spesifikasi' => 'Wireless 2D',
        ])->assertRedirect(route('barang.index'));

        $barang = Barang::firstOrFail();

        $this->actingAs($staff)->get("/barang/{$barang->id_barang}/edit")->assertOk();
        $this->actingAs($staff)->put("/barang/{$barang->id_barang}", [
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Scanner Barcode Pro',
            'kategori' => 'Elektronik',
            'satuan' => 'Unit',
            'spesifikasi' => 'Wireless 2D USB',
        ])->assertRedirect(route('barang.index'));

        $this->actingAs($staff)->delete("/barang/{$barang->id_barang}")
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseCount('barang', 1);

        $this->actingAs($admin)->delete("/barang/{$barang->id_barang}")
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseCount('barang', 0);
    }

    public function test_vendor_crud_and_role_permissions(): void
    {
        $staff = User::factory()->create(['role' => 'petugas']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($staff)->get('/vendor')->assertOk();
        $this->actingAs($staff)->get('/vendor/create')->assertOk();

        $this->actingAs($staff)->post('/vendor', [
            'nama_perusahaan' => 'PT Logistik Nusantara',
            'alamat' => 'Jl. Merdeka No. 1',
            'pic' => 'Budi',
            'kontak' => '08123456789',
            'status' => 'Aktif',
        ])->assertRedirect(route('vendor.index'));

        $vendor = Vendor::firstOrFail();

        $this->actingAs($staff)->get("/vendor/{$vendor->id}/edit")->assertOk();
        $this->actingAs($staff)->put("/vendor/{$vendor->id}", [
            'nama_perusahaan' => 'PT Logistik Nusantara',
            'alamat' => 'Jl. Merdeka No. 2',
            'pic' => 'Budi Santoso',
            'kontak' => '08123456789',
            'status' => 'Nonaktif',
        ])->assertRedirect(route('vendor.index'));

        $this->actingAs($staff)->delete("/vendor/{$vendor->id}")
            ->assertRedirect(route('vendor.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseCount('vendor', 1);

        $this->actingAs($admin)->delete("/vendor/{$vendor->id}")
            ->assertRedirect(route('vendor.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseCount('vendor', 0);
    }

    public function test_vehicle_asset_crud_and_role_permissions(): void
    {
        $staff = User::factory()->create(['role' => 'petugas']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($staff)->get('/kendaraan')->assertOk();
        $this->actingAs($staff)->get('/kendaraan/create')->assertOk();

        $this->actingAs($staff)->post('/kendaraan', [
            'Nomor_Seri' => 'FLT-001',
            'Jenis_Kendaraan' => 'Forklift',
            'Kondisi' => 'Baik',
            'Tanggal_Akhir_Perawatan' => '2026-12-01',
        ])->assertRedirect(route('vehicle_asset.daftar_kendaraan'));

        $asset = VehicleAsset::findOrFail('FLT-001');

        $this->actingAs($staff)->get("/kendaraan/{$asset->Nomor_Seri}/edit")->assertOk();
        $this->actingAs($staff)->put("/kendaraan/{$asset->Nomor_Seri}", [
            'Kondisi' => 'Perlu Servis',
            'Tanggal_Akhir_Perawatan' => '2026-12-10',
        ])->assertRedirect(route('vehicle_asset.daftar_kendaraan'));

        $this->assertSame('Perlu Servis', $asset->fresh()->Kondisi);

        $this->actingAs($staff)->delete("/kendaraan/{$asset->Nomor_Seri}")->assertForbidden();

        $this->actingAs($admin)->delete("/kendaraan/{$asset->Nomor_Seri}")
            ->assertRedirect(route('vehicle_asset.daftar_kendaraan'));
        $this->assertDatabaseCount('vehicle_asset', 0);
    }

    public function test_api_raks_crud(): void
    {
        $create = $this->postJson('/api/raks', [
            'kode_rak' => 'API-01',
            'zona' => 'C',
            'status' => 'Tersedia',
        ]);
        $create->assertCreated()->assertJsonPath('data.kode_rak', 'API-01');

        $id = $create->json('data.id');

        $this->getJson('/api/raks')->assertOk()->assertJsonPath('success', true);
        $this->getJson("/api/raks/{$id}")->assertOk()->assertJsonPath('data.kode_rak', 'API-01');
        $this->putJson("/api/raks/{$id}", ['status' => 'Terisi'])->assertOk()->assertJsonPath('data.status', 'Terisi');
        $this->deleteJson("/api/raks/{$id}")->assertOk()->assertJsonPath('success', true);
    }

    public function test_database_seeder_runs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'radit@example.com',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'petugas@example.com',
            'role' => 'petugas',
        ]);
        $this->assertDatabaseCount('rak', 5);
        $this->assertDatabaseCount('barang', 5);
        $this->assertDatabaseCount('vendor', 4);
        $this->assertDatabaseCount('vehicle_asset', 4);
    }
}
