<?php

namespace Tests\Feature\Certificate;

use App\Enums\LaporanStatus;
use App\Enums\UserRole;
use App\Models\Certificate;
use App\Models\Divisi;
use App\Models\DosenPembimbing;
use App\Models\Laporan;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapangan;
use App\Models\PenempatanMagang;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_generate_certificate(): void
    {
        $this->seed();

        $admin = User::role(UserRole::Admin->value)->firstOrFail();
        $mahasiswa = $this->eligibleMahasiswa();

        $this->actingAs($admin)
            ->post(route('admin.certificates.store', $mahasiswa))
            ->assertRedirect();

        $this->assertDatabaseHas('certificates', [
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'generated',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $mahasiswa->user_id,
            'message' => 'Sertifikat magang Anda sudah tersedia.',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'certificate_generated',
        ]);

        $this->assertNotEmpty(Certificate::query()->where('mahasiswa_id', $mahasiswa->id)->value('verification_token'));
    }

    public function test_certificate_snapshot_is_stored_correctly(): void
    {
        $this->seed();

        $admin = User::role(UserRole::Admin->value)->firstOrFail();
        $mahasiswa = $this->eligibleMahasiswa();
        $penempatan = $mahasiswa->penempatanMagangs()->with('divisi')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.certificates.store', $mahasiswa));

        $this->assertDatabaseHas('certificates', [
            'mahasiswa_id' => $mahasiswa->id,
            'penempatan_id' => $penempatan->id,
            'snapshot_nama' => 'Mahasiswa Sertifikat',
            'snapshot_nim' => 'CERT-MHS-001',
            'snapshot_program_studi' => 'Teknik Informatika',
            'snapshot_divisi' => $penempatan->divisi->nama_divisi,
            'snapshot_nilai_akhir' => 88,
        ]);
    }

    public function test_certificate_keeps_old_snapshot_after_source_data_changes(): void
    {
        $this->seed();

        $admin = User::role(UserRole::Admin->value)->firstOrFail();
        $mahasiswa = $this->eligibleMahasiswa();

        $this->actingAs($admin)->post(route('admin.certificates.store', $mahasiswa));
        $certificate = Certificate::query()->where('mahasiswa_id', $mahasiswa->id)->firstOrFail();

        $mahasiswa->user->update(['name' => 'Nama Baru']);
        $mahasiswa->update(['nim' => 'NIM-BARU', 'prodi' => 'Sistem Informasi']);
        $mahasiswa->penempatanMagangs()->firstOrFail()->divisi->update(['nama_divisi' => 'Divisi Baru']);
        $mahasiswa->penilaian->update(['nilai_akhir' => 70]);

        $certificate->refresh();

        $this->assertSame('Mahasiswa Sertifikat', $certificate->snapshot_nama);
        $this->assertSame('CERT-MHS-001', $certificate->snapshot_nim);
        $this->assertSame('Teknik Informatika', $certificate->snapshot_program_studi);
        $this->assertSame('88.00', $certificate->snapshot_nilai_akhir);

        $this->actingAs($admin)
            ->get(route('admin.certificates.show', $certificate))
            ->assertOk()
            ->assertSee('Mahasiswa Sertifikat')
            ->assertSee('CERT-MHS-001')
            ->assertDontSee('Nama Baru')
            ->assertDontSee('NIM-BARU');
    }

    public function test_mahasiswa_can_download_own_certificate(): void
    {
        $this->seed();

        $mahasiswa = $this->eligibleMahasiswa();
        $certificate = $this->certificateFor($mahasiswa);

        $this->actingAs($mahasiswa->user)
            ->get(route('mahasiswa.certificates.download', $certificate))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_certificate_verification_page_is_valid_for_real_token(): void
    {
        $this->seed();

        $mahasiswa = $this->eligibleMahasiswa();
        $certificate = $this->certificateFor($mahasiswa);

        $this->get(route('certificates.verify', $certificate->verification_token))
            ->assertOk()
            ->assertSee('VALID')
            ->assertSee($certificate->snapshot_nama)
            ->assertSee($certificate->nomor_sertifikat);
    }

    public function test_certificate_verification_page_is_invalid_for_wrong_token(): void
    {
        $this->get(route('certificates.verify', 'wrong-token'))
            ->assertOk()
            ->assertSee('INVALID')
            ->assertSee('Sertifikat Tidak Valid')
            ->assertDontSee('Sertifikat Magang Terverifikasi');
    }

    public function test_mahasiswa_cannot_access_other_certificate(): void
    {
        $this->seed();

        $owner = $this->eligibleMahasiswa();
        $other = $this->eligibleMahasiswa('other@student.test', 'MHS-OTHER-001');
        $certificate = $this->certificateFor($owner);

        $this->actingAs($other->user)
            ->get(route('mahasiswa.certificates.show', $certificate))
            ->assertForbidden();
    }

    public function test_non_admin_role_cannot_generate_certificate(): void
    {
        $this->seed();

        $dosen = User::role(UserRole::DosenPembimbing->value)->firstOrFail();
        $mahasiswa = $this->eligibleMahasiswa();

        $this->actingAs($dosen)
            ->post(route('admin.certificates.store', $mahasiswa))
            ->assertForbidden();
    }

    private function eligibleMahasiswa(string $email = 'student-certificate@test.com', string $nim = 'CERT-MHS-001'): Mahasiswa
    {
        $user = User::factory()->create([
            'name' => 'Mahasiswa Sertifikat',
            'email' => $email,
            'role' => UserRole::Mahasiswa->value,
        ]);
        $user->syncRoles([UserRole::Mahasiswa->value]);

        $mahasiswa = Mahasiswa::query()->create([
            'user_id' => $user->id,
            'nim' => $nim,
            'prodi' => 'Teknik Informatika',
            'fakultas' => 'Teknik',
            'semester' => 6,
        ]);

        $divisi = Divisi::query()->firstOrFail();
        $dosen = DosenPembimbing::query()->firstOrFail();
        $pembimbing = PembimbingLapangan::query()->firstOrFail();

        PenempatanMagang::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'divisi_id' => $divisi->id,
            'dosen_pembimbing_id' => $dosen->id,
            'pembimbing_lapangan_id' => $pembimbing->id,
            'start_date' => now()->subMonths(3)->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'status' => 'completed',
        ]);

        Laporan::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'file_pdf' => 'laporan/test.pdf',
            'status' => LaporanStatus::Approved->value,
        ]);

        Penilaian::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'nilai_dosen' => 90,
            'nilai_pembimbing' => 86,
            'nilai_akhir' => 88,
        ]);

        return $mahasiswa->refresh();
    }

    private function certificateFor(Mahasiswa $mahasiswa): Certificate
    {
        $penempatan = $mahasiswa->penempatanMagangs()->firstOrFail();

        return Certificate::query()->create([
            'mahasiswa_id' => $mahasiswa->id,
            'penempatan_id' => $penempatan->id,
            'nomor_sertifikat' => 'CERT/SIMMAGANG/2026/'.$mahasiswa->id,
            'snapshot_nama' => $mahasiswa->user->name,
            'snapshot_nim' => $mahasiswa->nim,
            'snapshot_program_studi' => $mahasiswa->prodi,
            'snapshot_divisi' => $penempatan->divisi->nama_divisi,
            'snapshot_periode_mulai' => $penempatan->start_date,
            'snapshot_periode_selesai' => $penempatan->end_date,
            'snapshot_nilai_akhir' => 88,
            'tanggal_terbit' => now()->toDateString(),
            'file_path' => 'certificates/test.pdf',
            'status' => 'generated',
            'verification_token' => 'test-token-'.$mahasiswa->id.'-'.str()->random(32),
        ]);
    }
}
