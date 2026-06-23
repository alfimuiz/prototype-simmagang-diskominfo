<?php

namespace Tests\Feature;

use App\Enums\MasterStatus;
use App\Enums\UserRole;
use App\Models\Divisi;
use App\Models\DosenPembimbing;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleFlowAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard_and_manage_divisi(): void
    {
        $this->seed();

        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');

        $this->actingAs($admin)
            ->post(route('admin.divisi.store'), [
                'nama_divisi' => 'QA Test Divisi',
                'deskripsi' => 'Dibuat oleh automated QA test.',
                'kuota' => 3,
                'status' => MasterStatus::Active->value,
            ])
            ->assertRedirect(route('admin.divisi.index'));

        $divisi = Divisi::query()->where('nama_divisi', 'QA Test Divisi')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.divisi.update', $divisi), [
                'nama_divisi' => 'QA Test Divisi Updated',
                'deskripsi' => 'Diperbarui oleh automated QA test.',
                'kuota' => 4,
                'status' => MasterStatus::Active->value,
            ])
            ->assertRedirect(route('admin.divisi.index'));

        $this->assertDatabaseHas('divisis', [
            'id' => $divisi->id,
            'nama_divisi' => 'QA Test Divisi Updated',
            'kuota' => 4,
        ]);
    }

    public function test_each_role_can_access_its_own_dashboard_and_pages(): void
    {
        $this->seed();

        $admin = $this->userWithRole(UserRole::Admin);
        $mahasiswa = $this->userWithRole(UserRole::Mahasiswa);
        $dosen = $this->userWithRole(UserRole::DosenPembimbing);
        $pembimbing = $this->userWithRole(UserRole::PembimbingLapangan);

        Mahasiswa::query()->create([
            'user_id' => $mahasiswa->id,
            'nim' => 'QA-MHS-001',
            'prodi' => 'Teknik Informatika',
            'fakultas' => 'Teknik',
            'semester' => 6,
            'no_hp' => '081234567890',
            'alamat' => 'Alamat QA',
        ]);
        DosenPembimbing::query()->create([
            'user_id' => $dosen->id,
            'nidn' => 'QA-DOSEN-001',
            'bidang' => 'Sistem Informasi',
        ]);
        PembimbingLapangan::query()->create([
            'user_id' => $pembimbing->id,
            'nip' => 'QA-PEMB-001',
            'jabatan' => 'Pembimbing QA',
            'divisi_id' => Divisi::query()->firstOrFail()->id,
        ]);

        $this->actingAs($admin)->get(route('admin.pengajuan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.penempatan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.absensi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.absensi.print'))->assertOk();
        $this->actingAs($admin)->get(route('admin.absensi.export.pdf'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.laporan.export.pdf'))->assertOk();
        $this->actingAs($admin)->get(route('admin.penilaian.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.penilaian.export.pdf'))->assertOk();

        $this->actingAs($mahasiswa)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('profile.edit'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.pengajuan.create'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.absensi.index'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.absensi.print'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.absensi.export.pdf'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.logbook.create'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.laporan.create'))->assertOk();

        $this->actingAs($dosen)->get(route('dosen.dashboard'))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.laporan.index'))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.laporan.export.pdf'))->assertOk();
        $this->actingAs($dosen)->get(route('dosen.penilaian.index'))->assertOk();

        $this->actingAs($pembimbing)->get(route('pembimbing.dashboard'))->assertOk();
        $this->actingAs($pembimbing)->get(route('pembimbing.laporan.index'))->assertOk();
        $this->actingAs($pembimbing)->get(route('pembimbing.laporan.export.pdf'))->assertOk();
        $this->actingAs($pembimbing)->get(route('pembimbing.penilaian.index'))->assertOk();
    }

    public function test_roles_cannot_access_other_role_areas(): void
    {
        $this->seed();

        $mahasiswa = $this->userWithRole(UserRole::Mahasiswa);
        $dosen = $this->userWithRole(UserRole::DosenPembimbing);
        $pembimbing = $this->userWithRole(UserRole::PembimbingLapangan);

        $this->actingAs($mahasiswa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($mahasiswa)->get(route('admin.divisi.index'))->assertForbidden();
        $this->actingAs($dosen)->get(route('pembimbing.dashboard'))->assertForbidden();
        $this->actingAs($pembimbing)->get(route('admin.dashboard'))->assertForbidden();
    }

    private function userWithRole(UserRole $role): User
    {
        $user = User::factory()->create(['role' => $role->value]);
        $user->assignRole($role->value);

        return $user;
    }
}
