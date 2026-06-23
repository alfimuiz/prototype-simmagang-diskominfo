@include('layouts.role-shell', [
    'slot' => $slot,
    'header' => $header ?? null,
    'roleTitle' => 'Portal Dosen',
    'roleSubtitle' => 'Pembimbing Akademik',
    'dashboardRoute' => 'dosen.dashboard',
    'menus' => [
        ['label' => 'Dashboard', 'route' => 'dosen.dashboard', 'active' => 'dosen.dashboard', 'icon' => 'D'],
        ['label' => 'Laporan', 'route' => 'dosen.laporan.index', 'active' => 'dosen.laporan.*', 'icon' => 'LP'],
        ['label' => 'Penilaian', 'route' => 'dosen.penilaian.index', 'active' => 'dosen.penilaian.*', 'icon' => 'NL'],
    ],
])
