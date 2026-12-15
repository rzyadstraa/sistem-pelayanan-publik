<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $warga;
    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');

        $this->admin   = $this->makeUser('admin', 'ADMIN');
        $this->warga   = $this->makeUser('warga1', 'WARGA');
        $this->service = Service::create(['kode' => 'KTP', 'nama' => 'KTP', 'deskripsi' => 'x', 'sla_hari' => 3]);
    }

    private function makeUser(string $username, string $role): User
    {
        return User::create([
            'username' => $username,
            'nik'      => str_pad((string) random_int(1, 999999), 16, '0', STR_PAD_LEFT),
            'password' => bcrypt('password'),
            'role'     => $role,
        ]);
    }

    private function application(string $status, ?User $owner = null): Application
    {
        return Application::create([
            'user_id'    => ($owner ?? $this->warga)->id,
            'service_id' => $this->service->id,
            'status'     => $status,
            'tanggal'    => now(),
        ]);
    }

    // ---------- Status tidak bisa lompat ----------

    public function test_permohonan_ditolak_tidak_bisa_disetujui_lagi(): void
    {
        $app = $this->application('DITOLAK');

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/approve")
            ->assertSessionHas('error');

        $this->assertSame('DITOLAK', $app->fresh()->status);
        $this->assertSame(0, $app->statusHistory()->count());
    }

    public function test_permohonan_menunggu_tidak_bisa_langsung_selesai(): void
    {
        $app = $this->application('MENUNGGU_VERIFIKASI');

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/complete", [
            'nomor_surat' => '470/1',
            'file'        => UploadedFile::fake()->create('hasil.pdf', 10, 'application/pdf'),
        ])->assertSessionHas('error');

        $this->assertSame('MENUNGGU_VERIFIKASI', $app->fresh()->status);
        $this->assertSame(0, $app->outputDocuments()->count());
    }

    public function test_menyetujui_dua_kali_hanya_tercatat_sekali(): void
    {
        $app = $this->application('MENUNGGU_VERIFIKASI');

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/approve")->assertSessionHas('success');
        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/approve")->assertSessionHas('error');

        $this->assertSame('DIPROSES', $app->fresh()->status);
        $this->assertSame(1, $app->statusHistory()->count());
        $this->assertSame('MENUNGGU_VERIFIKASI', $app->statusHistory()->first()->from_status);
    }

    public function test_admin_bisa_menolak_dengan_alasan_dan_warga_melihat_alasannya(): void
    {
        $this->warga->profile()->create(['nik' => $this->warga->nik, 'nama' => 'Budi', 'no_wa' => '0812', 'alamat' => 'Gebog']);
        $app = $this->application('MENUNGGU_VERIFIKASI');

        $this->actingAs($this->admin)->get('/admin/applications/incoming')
            ->assertOk()->assertSee('name="reason"', false);

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/reject", ['reason' => 'pendek'])
            ->assertSessionHasErrors('reason');
        $this->assertSame('MENUNGGU_VERIFIKASI', $app->fresh()->status);

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/reject", ['reason' => 'Dokumen tidak terbaca atau buram.'])
            ->assertSessionHas('success');
        $this->assertSame('DITOLAK', $app->fresh()->status);

        $this->actingAs($this->warga)->get('/warga/applications')
            ->assertSee('Dokumen tidak terbaca atau buram.');
    }

    // ---------- Selesai wajib dengan dokumen ----------

    public function test_selesaikan_tanpa_file_ditolak(): void
    {
        $app = $this->application('DIPROSES');

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/complete", ['nomor_surat' => '470/1'])
            ->assertSessionHasErrors('file');

        $this->assertSame('DIPROSES', $app->fresh()->status);
    }

    public function test_selesaikan_dengan_file_menyimpan_dokumen_secara_privat(): void
    {
        $app = $this->application('DIPROSES');

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/complete", [
            'nomor_surat' => '470/1',
            'file'        => UploadedFile::fake()->create('hasil.pdf', 10, 'application/pdf'),
        ])->assertSessionHas('success');

        $app->refresh();
        $this->assertSame('SELESAI', $app->status);
        $doc = $app->outputDocuments()->sole();
        Storage::disk('local')->assertExists($doc->file_path);
        Storage::disk('public')->assertMissing($doc->file_path);
    }

    public function test_dokumen_hasil_terakhir_tidak_bisa_dihapus(): void
    {
        $app = $this->application('SELESAI');
        $doc = $app->attachOutputDocument(UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'), '470/1');

        $this->actingAs($this->admin)->delete("/admin/uploads/{$doc->id}")->assertSessionHas('error');
        $this->assertModelExists($doc);

        $app->attachOutputDocument(UploadedFile::fake()->create('b.pdf', 10, 'application/pdf'), '470/2');
        $this->actingAs($this->admin)->delete("/admin/uploads/{$doc->id}")->assertSessionHas('success');
        $this->assertModelMissing($doc);
    }

    public function test_upload_tambahan_hanya_untuk_permohonan_selesai(): void
    {
        $app = $this->application('DIPROSES');

        $this->actingAs($this->admin)->post('/admin/uploads', [
            'application_id' => $app->id,
            'nomor_surat'    => '470/1',
            'file'           => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
        ])->assertSessionHas('error');

        $this->assertSame(0, $app->outputDocuments()->count());
    }

    // ---------- Dokumen warga privat ----------

    public function test_dokumen_pendukung_disimpan_privat_dan_hanya_bisa_dibuka_pemilik_atau_admin(): void
    {
        $this->actingAs($this->warga)->post('/warga/applications', [
            'service_id' => $this->service->id,
            'documents'  => [['nama_dokumen' => 'KTP', 'file' => UploadedFile::fake()->create('ktp.pdf', 10, 'application/pdf')]],
        ]);

        $doc = Application::sole()->documents()->sole();
        Storage::disk('local')->assertExists($doc->file_path);
        Storage::disk('public')->assertMissing($doc->file_path);

        $this->actingAs($this->warga)->get($doc->url)->assertOk();
        $this->actingAs($this->admin)->get($doc->url)->assertOk();
        $this->actingAs($this->makeUser('warga2', 'WARGA'))->get($doc->url)->assertForbidden();

        auth()->logout();
        $this->get($doc->url)->assertRedirect('/login');
    }

    public function test_file_lama_di_disk_public_masih_bisa_dibuka(): void
    {
        $app = $this->application('MENUNGGU_VERIFIKASI');
        Storage::disk('public')->put('documents/lama.png', 'isi');
        $doc = $app->documents()->create(['nama_dokumen' => 'KTP', 'file_path' => 'documents/lama.png']);

        $this->actingAs($this->warga)->get($doc->url)->assertOk();
    }

    public function test_halaman_yang_diubah_tampil_dengan_tautan_privat(): void
    {
        $this->warga->profile()->create(['nik' => $this->warga->nik, 'nama' => 'Budi', 'no_wa' => '0812', 'alamat' => 'Gebog']);
        $menunggu = $this->application('MENUNGGU_VERIFIKASI');
        $doc = $menunggu->documents()->create(['nama_dokumen' => 'KTP', 'file_path' => 'documents/1/a.png']);
        $this->application('DIPROSES');
        $selesai = $this->application('SELESAI');
        $out = $selesai->attachOutputDocument(UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'), '470/1');

        $this->actingAs($this->admin)->get('/admin/applications/incoming')->assertOk()->assertDontSee('/storage/documents');
        $this->actingAs($this->admin)->get('/admin/applications/processing')->assertOk()->assertSee('Selesaikan &amp; Kirim ke Warga', false);
        $this->actingAs($this->admin)->get('/admin/uploads')->assertOk()->assertDontSee('/storage/outputs');
        $this->actingAs($this->warga)->get('/warga/applications')->assertOk()
            ->assertSee(str_replace('/', '\/', $doc->url), false);

        $this->assertStringContainsString('/files/output-documents/', $out->url);
    }

    public function test_hapus_permohonan_ikut_menghapus_file(): void
    {
        $app = $this->application('MENUNGGU_VERIFIKASI');
        Storage::disk('local')->put('documents/x/a.png', 'isi');
        $app->documents()->create(['nama_dokumen' => 'KTP', 'file_path' => 'documents/x/a.png']);

        $this->actingAs($this->warga)->delete("/warga/applications/{$app->id}");

        Storage::disk('local')->assertMissing('documents/x/a.png');
        $this->assertModelMissing($app);
    }

    // ---------- Pengajuan: dokumen wajib ----------

    public function test_permohonan_tanpa_dokumen_ditolak(): void
    {
        $this->actingAs($this->warga)->post('/warga/applications', ['service_id' => $this->service->id])
            ->assertSessionHasErrors('documents');

        $this->actingAs($this->warga)->post('/warga/applications', [
            'service_id' => $this->service->id,
            'documents'  => [['nama_dokumen' => 'KTP']], // tanpa file
        ])->assertSessionHasErrors('documents.0.file');

        $this->assertSame(0, Application::count());
    }

    public function test_permohonan_ditolak_bisa_diajukan_ulang_dengan_layanan_terpilih(): void
    {
        $app = $this->application('DITOLAK');
        $app->statusHistory()->create([
            'changed_by' => $this->admin->id, 'from_status' => 'MENUNGGU_VERIFIKASI', 'to_status' => 'DITOLAK',
            'catatan' => 'Permohonan ditolak. Alasan: Foto KTP buram sekali.', 'tanggal' => now(),
        ]);

        $resubmitUrl = route('warga.applications.create', ['service' => $this->service->id]);

        $this->actingAs($this->warga)->get('/warga/applications')
            ->assertSee('Alasan: Foto KTP buram sekali.')
            ->assertSee($resubmitUrl, false);

        $this->actingAs($this->warga)->get($resubmitUrl)
            ->assertOk()
            ->assertSee('value="' . $this->service->id . '" selected', false);
    }

    // ---------- SLA: hari kerja sejak disetujui ----------

    public function test_sla_dihitung_dalam_hari_kerja_sejak_disetujui(): void
    {
        $this->travelTo('2026-12-14 10:00'); // Senin
        $service = Service::create(['kode' => 'KK', 'nama' => 'KK', 'deskripsi' => 'x', 'sla_hari' => 5]);
        $app = Application::create(['user_id' => $this->warga->id, 'service_id' => $service->id, 'status' => 'DIPROSES', 'tanggal' => '2026-12-01 09:00']);
        $app->statusHistory()->create([
            'changed_by' => $this->admin->id, 'from_status' => 'MENUNGGU_VERIFIKASI', 'to_status' => 'DIPROSES',
            'catatan' => 'ok', 'tanggal' => '2026-12-07 09:00', // Senin minggu lalu
        ]);

        $sla = $app->fresh()->slaSummary();

        // 7 hari kalender, tapi hanya 5 hari kerja -> belum terlambat
        $this->assertSame('2026-12-07', $sla['mulai']);
        $this->assertSame(5, $sla['hari_berlalu']);
        $this->assertFalse($sla['terlambat']);

        $this->travelTo('2026-12-15 10:00'); // Selasa: 6 hari kerja -> terlambat
        $this->assertTrue($app->fresh()->slaSummary()['terlambat']);
    }

    // ---------- Notifikasi WhatsApp & jadwal ----------

    public function test_setelah_disetujui_petugas_mendapat_tautan_wa_untuk_warga(): void
    {
        $this->warga->profile()->create(['nik' => $this->warga->nik, 'nama' => 'Budi', 'no_wa' => '0812-3456-7890', 'alamat' => 'Gebog']);
        $app = $this->application('MENUNGGU_VERIFIKASI');

        $response = $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/approve");

        $wa = session('wa_notify');
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $wa);
        $this->assertStringContainsString(rawurlencode('sedang diproses'), $wa);
        $response->assertSessionHas('success');
    }

    public function test_jadwal_mendatang_dibatalkan_saat_permohonan_ditolak(): void
    {
        $app = $this->application('MENUNGGU_VERIFIKASI');
        $schedule = $app->schedule()->create([
            'assigned_to' => $this->admin->id, 'tanggal_waktu' => now()->addDays(2), 'metode' => 'WA', 'status' => 'TERJADWAL',
        ]);

        $this->actingAs($this->admin)->post("/admin/applications/{$app->id}/reject", ['reason' => 'Dokumen tidak lengkap sama sekali.']);

        $this->assertSame('DIBATALKAN', $schedule->fresh()->status);
    }

    public function test_jadwal_baru_selalu_terjadwal_dan_hanya_untuk_permohonan_berjalan(): void
    {
        $menunggu = $this->application('MENUNGGU_VERIFIKASI');
        $selesai  = $this->application('SELESAI');

        $this->actingAs($this->admin)->post('/admin/schedules', [
            'application_id' => $menunggu->id, 'tanggal_waktu' => now()->addDay()->format('Y-m-d\TH:i'), 'metode' => 'Chat', 'status' => 'SELESAI',
        ])->assertSessionHas('success');
        $this->assertSame('TERJADWAL', $menunggu->schedule->status);

        $this->actingAs($this->admin)->post('/admin/schedules', [
            'application_id' => $selesai->id, 'tanggal_waktu' => now()->addDay()->format('Y-m-d\TH:i'), 'metode' => 'WA',
        ])->assertSessionHas('error');

        $this->actingAs($this->admin)->post('/admin/schedules', [
            'application_id' => $this->application('DIPROSES')->id, 'tanggal_waktu' => now()->subDay()->format('Y-m-d\TH:i'), 'metode' => 'WA',
        ])->assertSessionHasErrors('tanggal_waktu');
    }

    // ---------- Profil warga: NIK sinkron ----------

    public function test_ubah_nik_di_profil_ikut_mengubah_nik_login(): void
    {
        $this->warga->profile()->create(['nik' => $this->warga->nik, 'nama' => 'Budi', 'no_wa' => '0812', 'alamat' => 'Gebog']);

        $this->actingAs($this->warga)->post('/warga/profile', [
            'nik' => '3319099999990001', 'nama' => 'Budi', 'alamat' => 'Gebog', 'no_wa' => '0812', 'username' => $this->warga->username,
        ])->assertRedirect(route('warga.profile'));

        $this->assertSame('3319099999990001', $this->warga->fresh()->nik);
        $this->assertSame('3319099999990001', $this->warga->fresh()->profile->nik);
    }

    public function test_nik_profil_tidak_boleh_sama_dengan_warga_lain(): void
    {
        $this->warga->profile()->create(['nik' => $this->warga->nik, 'nama' => 'Budi', 'no_wa' => '0812', 'alamat' => 'Gebog']);
        $lain = $this->makeUser('warga2', 'WARGA');

        $this->actingAs($this->warga)->post('/warga/profile', [
            'nik' => $lain->nik, 'nama' => 'Budi', 'alamat' => 'Gebog', 'no_wa' => '0812', 'username' => $this->warga->username,
        ])->assertSessionHasErrors('nik');
    }
}
