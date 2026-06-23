@include('layouts.role-shell', [
    'slot' => $slot,
    'header' => $header ?? null,
    'roleTitle' => 'Portal Pembimbing',
    'roleSubtitle' => 'Pembimbing Lapangan',
    'dashboardRoute' => 'pembimbing.dashboard',
    'menus' => [
        ['label' => 'Dashboard', 'route' => 'pembimbing.dashboard', 'active' => 'pembimbing.dashboard', 'icon' => 'D'],
        ['label' => 'Laporan', 'route' => 'pembimbing.laporan.index', 'active' => 'pembimbing.laporan.*', 'icon' => 'LP'],
        ['label' => 'Penilaian', 'route' => 'pembimbing.penilaian.index', 'active' => 'pembimbing.penilaian.*', 'icon' => 'NL'],
    ],
])
