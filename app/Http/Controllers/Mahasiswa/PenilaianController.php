<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Penilaian::class);

        return view('mahasiswa.penilaian.index', [
            'penilaian' => auth()->user()->mahasiswa?->penilaian,
        ]);
    }
}
