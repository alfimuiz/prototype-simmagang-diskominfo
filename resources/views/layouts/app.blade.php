@php
    $layout = match (auth()->user()?->role) {
        \App\Enums\UserRole::Admin->value => 'layouts.admin',
        \App\Enums\UserRole::Mahasiswa->value => 'layouts.mahasiswa',
        \App\Enums\UserRole::DosenPembimbing->value => 'layouts.dosen',
        \App\Enums\UserRole::PembimbingLapangan->value => 'layouts.pembimbing',
        default => 'layouts.mahasiswa',
    };
@endphp

@include($layout, ['slot' => $slot, 'header' => $header ?? null])
