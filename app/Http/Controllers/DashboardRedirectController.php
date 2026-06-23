<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        return match ($user->role) {
            UserRole::Admin->value => redirect()->route('admin.dashboard'),
            UserRole::Mahasiswa->value => redirect()->route('mahasiswa.dashboard'),
            UserRole::DosenPembimbing->value => redirect()->route('dosen.dashboard'),
            UserRole::PembimbingLapangan->value => redirect()->route('pembimbing.dashboard'),
            default => redirect()->route('profile.edit'),
        };
    }
}
