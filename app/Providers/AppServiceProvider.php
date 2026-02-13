<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Pengaturan;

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
        Schema::defaultStringLength(191);

        // Setting Carbon ke Bahasa Indonesia
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        // Share pengaturan ke semua view
        View::composer('*', function ($view) {
            $pengaturan = Pengaturan::first();

            // Jika belum ada pengaturan, buat default
            if (!$pengaturan) {
                $pengaturan = Pengaturan::create([
                    'nama_pesantren' => 'Pesantren Ruuhul Qur\'an Mumtaz',
                    'alamat' => 'Kp. Cilengkrang 1 No.des, RT.01/03, Cilengkrang, Kec. Cilengkrang, Kab. Bandung, Jawa Barat',
                    'telepon' => '022-1234567',
                    'email' => 'info@rqm.ac.id',
                    'tahun_ajaran' => '2024/2025',
                    'semester' => 'Genap',
                ]);
            }

            $view->with('pengaturan', $pengaturan);
        });
    }
}
