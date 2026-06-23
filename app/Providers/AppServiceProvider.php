<?php

namespace App\Providers;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Laporan;
use App\Models\Logbook;
use App\Models\LokasiMagang;
use App\Models\PenempatanMagang;
use App\Models\PengajuanMagang;
use App\Models\Penilaian;
use App\Models\Periode;
use App\Policies\AbsensiPolicy;
use App\Policies\DivisiPolicy;
use App\Policies\LaporanPolicy;
use App\Policies\LogbookPolicy;
use App\Policies\LokasiMagangPolicy;
use App\Policies\PenempatanMagangPolicy;
use App\Policies\PengajuanMagangPolicy;
use App\Policies\PenilaianPolicy;
use App\Policies\PeriodePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Divisi::class, DivisiPolicy::class);
        Gate::policy(Absensi::class, AbsensiPolicy::class);
        Gate::policy(Logbook::class, LogbookPolicy::class);
        Gate::policy(Laporan::class, LaporanPolicy::class);
        Gate::policy(Periode::class, PeriodePolicy::class);
        Gate::policy(LokasiMagang::class, LokasiMagangPolicy::class);
        Gate::policy(PengajuanMagang::class, PengajuanMagangPolicy::class);
        Gate::policy(PenempatanMagang::class, PenempatanMagangPolicy::class);
        Gate::policy(Penilaian::class, PenilaianPolicy::class);
    }
}
