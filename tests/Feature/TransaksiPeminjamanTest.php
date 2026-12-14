<?php

namespace Tests\Feature;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Skenario Pengujian Akhir UAS (Modul Bagian 3, langkah 6).
 */
class TransaksiPeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $dimas;
    private User $siti;
    private Peralatan $mikroskop;
    private TransaksiPeminjaman $pinjamDimas;
    private TransaksiPeminjaman $pinjamSiti;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->dimas = User::factory()->create(['role' => 'anggota', 'name' => 'Dimas Pratama']);
        $this->siti = User::factory()->create(['role' => 'anggota', 'name' => 'Siti Rahmawati']);

        $this->mikroskop = Peralatan::create([
            'kode_alat' => 'LAB-001', 'nama_alat' => 'Mikroskop', 'kategori' => 'Optik', 'stok' => 5, 'kondisi' => 'baik',
        ]);
        $multimeter = Peralatan::create([
            'kode_alat' => 'LAB-002', 'nama_alat' => 'Multimeter', 'kategori' => 'Elektronika', 'stok' => 10, 'kondisi' => 'baik',
        ]);

        $this->pinjamDimas = TransaksiPeminjaman::create([
            'user_id' => $this->dimas->id, 'peralatan_id' => $this->mikroskop->id, 'jumlah' => 1,
            'tanggal_pinjam' => '2026-12-10', 'status' => 'dipinjam',
        ]);
        $this->pinjamSiti = TransaksiPeminjaman::create([
            'user_id' => $this->siti->id, 'peralatan_id' => $multimeter->id, 'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-05', 'tanggal_kembali' => '2026-12-08', 'status' => 'dikembalikan',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/transaksi')->assertRedirect('/login');
        $this->get('/peralatan')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_can_crud_peralatan(): void
    {
        $this->actingAs($this->admin)->post('/peralatan', [
            'kode_alat' => 'LAB-009', 'nama_alat' => 'Osiloskop', 'kategori' => 'Elektronika', 'stok' => 3, 'kondisi' => 'rusak_ringan',
        ])->assertRedirect('/peralatan');
        $alat = Peralatan::where('kode_alat', 'LAB-009')->firstOrFail();

        $this->actingAs($this->admin)->put("/peralatan/{$alat->id}", [
            'kode_alat' => 'LAB-009', 'nama_alat' => 'Osiloskop Digital', 'kategori' => 'Elektronika', 'stok' => 4, 'kondisi' => 'baik',
        ])->assertRedirect('/peralatan');
        $this->assertDatabaseHas('peralatan', ['id' => $alat->id, 'nama_alat' => 'Osiloskop Digital', 'stok' => 4]);

        $this->actingAs($this->admin)->delete("/peralatan/{$alat->id}")->assertRedirect('/peralatan');
        $this->assertDatabaseMissing('peralatan', ['id' => $alat->id]);

        // Peralatan yang memiliki transaksi tidak boleh dihapus
        $this->actingAs($this->admin)->delete("/peralatan/{$this->mikroskop->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('peralatan', ['id' => $this->mikroskop->id]);
    }

    public function test_peralatan_validates_unique_kode_and_kondisi(): void
    {
        $this->actingAs($this->admin)->post('/peralatan', [
            'kode_alat' => 'LAB-001', 'nama_alat' => '', 'kategori' => 'X', 'stok' => -1, 'kondisi' => 'hancur',
        ])->assertSessionHasErrors(['kode_alat', 'nama_alat', 'stok', 'kondisi']);
    }

    public function test_anggota_cannot_manage_peralatan(): void
    {
        $this->actingAs($this->dimas)->get('/peralatan')->assertOk()->assertSee('Mikroskop');
        $this->actingAs($this->dimas)->get('/peralatan/create')->assertForbidden();
        $this->actingAs($this->dimas)->delete("/peralatan/{$this->mikroskop->id}")->assertForbidden();
    }

    public function test_peminjaman_mengurangi_stok_dan_menolak_stok_kurang(): void
    {
        $this->actingAs($this->dimas)->post('/transaksi', [
            'user_id' => $this->siti->id, 'peralatan_id' => $this->mikroskop->id, 'jumlah' => 3, 'tanggal_pinjam' => '2026-12-14',
        ])->assertRedirect('/transaksi');

        // user_id dipaksa menjadi milik anggota yang login
        $this->assertDatabaseHas('transaksi_peminjaman', ['user_id' => $this->dimas->id, 'jumlah' => 3, 'status' => 'dipinjam']);
        $this->assertSame(2, $this->mikroskop->fresh()->stok);

        $this->actingAs($this->dimas)->post('/transaksi', [
            'peralatan_id' => $this->mikroskop->id, 'jumlah' => 5, 'tanggal_pinjam' => '2026-12-14',
        ])->assertSessionHasErrors('jumlah');
        $this->assertSame(2, $this->mikroskop->fresh()->stok);
    }

    public function test_pengembalian_dan_hapus_mengembalikan_stok(): void
    {
        $this->actingAs($this->dimas)->put("/transaksi/{$this->pinjamDimas->id}", ['status' => 'dikembalikan'])
            ->assertRedirect('/transaksi');
        $this->assertSame(6, $this->mikroskop->fresh()->stok);
        $this->assertNotNull($this->pinjamDimas->fresh()->tanggal_kembali);

        $baru = TransaksiPeminjaman::create([
            'user_id' => $this->dimas->id, 'peralatan_id' => $this->mikroskop->id, 'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-14', 'status' => 'dipinjam',
        ]);
        $this->actingAs($this->admin)->delete("/transaksi/{$baru->id}")->assertRedirect('/transaksi');
        $this->assertSame(8, $this->mikroskop->fresh()->stok);
    }

    public function test_anggota_only_sees_and_edits_own_transaksi(): void
    {
        $this->actingAs($this->dimas)->get('/transaksi')
            ->assertOk()->assertSee('Mikroskop')->assertDontSee('Multimeter');

        $this->actingAs($this->dimas)->get("/transaksi/{$this->pinjamSiti->id}/edit")->assertForbidden();
        $this->actingAs($this->dimas)->put("/transaksi/{$this->pinjamSiti->id}", ['status' => 'dipinjam'])->assertForbidden();
        $this->actingAs($this->dimas)->delete("/transaksi/{$this->pinjamDimas->id}")->assertForbidden();
    }

    public function test_admin_sees_all_and_can_filter(): void
    {
        $this->actingAs($this->admin)->get('/transaksi')
            ->assertOk()->assertSee('Mikroskop')->assertSee('Multimeter');
        $this->actingAs($this->admin)->get('/transaksi?status=dikembalikan')
            ->assertOk()->assertSee('Multimeter')->assertDontSee('Mikroskop');
    }

    public function test_pdf_report_and_dashboard(): void
    {
        $this->actingAs($this->admin)->get('/transaksi/pdf')
            ->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($this->dimas)->get('/transaksi/pdf')->assertOk();
        $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertSee('Rekap Peminjaman Anggota');
    }
}
