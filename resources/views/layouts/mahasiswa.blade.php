@include('layouts.role-shell', [
    'slot' => $slot,
    'header' => $header ?? null,
    'roleTitle' => 'Portal Mahasiswa',
    'roleSubtitle' => 'Aktivitas Magang',
    'dashboardRoute' => 'mahasiswa.dashboard',
    'menus' => [
        ['label' => 'Dashboard', 'route' => 'mahasiswa.dashboard', 'active' => 'mahasiswa.dashboard', 'icon' => 'D'],
        ['label' => 'Pengajuan', 'route' => 'mahasiswa.pengajuan.index', 'active' => 'mahasiswa.pengajuan.*', 'icon' => 'PG'],
        ['label' => 'Absensi', 'route' => 'mahasiswa.absensi.index', 'active' => 'mahasiswa.absensi.*', 'icon' => 'AB'],
        ['label' => 'Logbook', 'route' => 'mahasiswa.logbook.index', 'active' => 'mahasiswa.logbook.*', 'icon' => 'LB'],
        ['label' => 'Laporan', 'route' => 'mahasiswa.laporan.index', 'active' => 'mahasiswa.laporan.*', 'icon' => 'LP'],
        ['label' => 'Penilaian', 'route' => 'mahasiswa.penilaian.index', 'active' => 'mahasiswa.penilaian.*', 'icon' => 'NL'],
        ['label' => 'Sertifikat', 'route' => 'mahasiswa.certificates.index', 'active' => 'mahasiswa.certificates.*', 'icon' => 'SR'],
    ],
])
