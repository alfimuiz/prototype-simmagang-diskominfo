<?php

namespace Tests\Feature;

use App\Enums\LaporanStatus;
use App\Enums\LogbookStatus;
use App\Models\Absensi;
use App\Models\AuditLog;
use App\Models\Divisi;
use App\Models\DosenPembimbing;
use App\Models\LokasiMagang;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapangan;
use App\Models\PengajuanMagang;
use App\Models\Periode;
use App\Models\SystemNotification;
use App\Models\User;
use Database\Seeders\TestAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalUatSimmagangTest extends TestCase
{
    use RefreshDatabase;

    public function test_final_uat_all_roles_and_core_flows(): void
    {
        Storage::fake('public');
        $this->seed();
        $this->seed(TestAccountSeeder::class);

        $admin = User::query()->where('email', 'admin@test.com')->firstOrFail();
        $mahasiswaUser = User::query()->where('email', 'mahasiswa@test.com')->firstOrFail();
        $dosenUser = User::query()->where('email', 'dosen@test.com')->firstOrFail();
        $pembimbingUser = User::query()->where('email', 'pembimbing@test.com')->firstOrFail();

        $mahasiswa = $mahasiswaUser->mahasiswa;
        $dosen = $dosenUser->dosenPembimbing;
        $pembimbing = $pembimbingUser->pembimbingLapangan;

        $this->post(route('login'), ['email' => 'admin@test.com', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->post(route('logout'))->assertRedirect('/');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('notifications.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.audit-log.index'))->assertOk();

        $this->actingAs($admin)->post(route('admin.divisi.store'), [
            'nama_divisi' => 'UAT Divisi',
            'deskripsi' => 'Divisi untuk final UAT',
            'kuota' => 5,
            'status' => 'active',
        ])->assertRedirect(route('admin.divisi.index'));
        $divisi = Divisi::query()->where('nama_divisi', 'UAT Divisi')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.periode.store'), [
            'nama_periode' => 'UAT 2026',
            'tahun' => 2026,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
            'status' => 'active',
        ])->assertRedirect(route('admin.periode.index'));
        $periode = Periode::query()->where('nama_periode', 'UAT 2026')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.lokasi-magang.store'), [
            'nama' => 'Kantor Diskominfo UAT',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'radius_meter' => 250,
        ])->assertRedirect(route('admin.lokasi-magang.index'));
        $lokasi = LokasiMagang::query()->where('nama', 'Kantor Diskominfo UAT')->firstOrFail();

        $this->actingAs($mahasiswaUser)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mahasiswaUser)->get(route('profile.edit'))->assertOk();
        $this->actingAs($mahasiswaUser)->post(route('mahasiswa.pengajuan.store'), [
            'periode_id' => $periode->id,
            'divisi_id' => $divisi->id,
            'surat_pengantar' => UploadedFile::fake()->create('surat-uat.pdf', 100, 'application/pdf'),
            'cv' => UploadedFile::fake()->create('cv-uat.pdf', 100, 'application/pdf'),
            'keterangan' => 'Pengajuan final UAT',
        ])->assertRedirect(route('mahasiswa.pengajuan.index'));
        $pengajuan = PengajuanMagang::query()->where('mahasiswa_id', $mahasiswa->id)->latest()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.pengajuan.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.pengajuan.approve', $pengajuan))->assertRedirect(route('admin.pengajuan.index'));
        $this->actingAs($admin)->post(route('admin.penempatan.store', $pengajuan), [
            'dosen_pembimbing_id' => $dosen->id,
            'pembimbing_lapangan_id' => $pembimbing->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
        ])->assertRedirect(route('admin.penempatan.index'));

        $this->actingAs($mahasiswaUser)->post(route('mahasiswa.absensi.checkin'), [
            'lokasi_magang_id' => $lokasi->id,
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ])->assertRedirect(route('mahasiswa.absensi.index'));
        $this->actingAs($mahasiswaUser)->post(route('mahasiswa.absensi.checkout'), [
            'lokasi_magang_id' => $lokasi->id,
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ])->assertRedirect(route('mahasiswa.absensi.index'));
        $this->assertDatabaseHas('absensis', ['mahasiswa_id' => $mahasiswa->id]);
        $this->assertNotNull(Absensi::query()->where('mahasiswa_id', $mahasiswa->id)->first()->jam_keluar);

        $this->actingAs($mahasiswaUser)->post(route('mahasiswa.logbook.store'), [
            'tanggal' => '2026-07-02',
            'kegiatan' => 'Final UAT logbook',
            'jam_mulai' => '08:00',
            'jam_selesai' => '16:00',
            'dokumentasi' => UploadedFile::fake()->create('dokumentasi-uat.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('mahasiswa.logbook.index'));
        $logbook = Logbook::query()->where('mahasiswa_id', $mahasiswa->id)->latest()->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.logbook.approve', $logbook), [
            'catatan' => 'Logbook UAT disetujui',
        ])->assertRedirect(route('admin.logbook.index'));
        $this->assertSame(LogbookStatus::Approved->value, $logbook->refresh()->status);

        $this->actingAs($mahasiswaUser)->post(route('mahasiswa.laporan.store'), [
            'file_pdf' => UploadedFile::fake()->create('laporan-uat.pdf', 100, 'application/pdf'),
            'catatan' => 'Laporan final UAT',
        ])->assertRedirect(route('mahasiswa.laporan.index'));
        $laporan = $mahasiswa->laporans()->latest()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.laporan.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.laporan.approve', $laporan), [
            'catatan' => 'Laporan UAT disetujui',
        ])->assertRedirect(route('admin.laporan.index'));
        $this->assertSame(LaporanStatus::Approved->value, $laporan->refresh()->status);

        $this->actingAs($dosenUser)->get(route('dosen.dashboard'))->assertOk();
        $this->actingAs($dosenUser)->get(route('dosen.laporan.index'))->assertOk();
        $this->actingAs($dosenUser)->patch(route('dosen.penilaian.update', $mahasiswa), [
            'nilai' => 90,
        ])->assertRedirect(route('dosen.penilaian.index'));

        $this->actingAs($pembimbingUser)->get(route('pembimbing.dashboard'))->assertOk();
        $this->actingAs($pembimbingUser)->get(route('pembimbing.laporan.index'))->assertOk();
        $this->actingAs($pembimbingUser)->patch(route('pembimbing.penilaian.update', $mahasiswa), [
            'nilai' => 80,
        ])->assertRedirect(route('pembimbing.penilaian.index'));

        $this->actingAs($mahasiswaUser)->get(route('mahasiswa.penilaian.index'))->assertOk();
        $this->assertDatabaseHas('penilaians', [
            'mahasiswa_id' => $mahasiswa->id,
            'nilai_dosen' => 90,
            'nilai_pembimbing' => 80,
            'nilai_akhir' => 85.00,
        ]);

        $this->assertTrue(SystemNotification::query()->where('user_id', $mahasiswaUser->id)->exists());
        $this->assertTrue(AuditLog::query()->whereNotNull('user_id')->exists());

        $this->actingAs($mahasiswaUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($dosenUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pembimbingUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($mahasiswaUser)->get(route('dosen.laporan.index'))->assertForbidden();
    }
}
