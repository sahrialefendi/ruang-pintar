<?php

namespace App\Providers;

use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Tugas;
use App\Observers\MateriObserver;
use App\Observers\NilaiObserver;
use App\Observers\TugasObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        Materi::observe(MateriObserver::class);
        Tugas::observe(TugasObserver::class);
        Nilai::observe(NilaiObserver::class);
    }
}
