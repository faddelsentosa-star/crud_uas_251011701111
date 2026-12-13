<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.public', 'public.*', 'layouts.admin', 'admin.*', 'auth.login'], function ($view) {
            $companyProfile = Schema::hasTable('company_profiles')
                ? CompanyProfile::current()
                : new CompanyProfile([
                    'nama_perusahaan' => 'Crème & Co. Patisserie',
                    'tagline' => 'Seni Patisserie Prancis dalam Hangatnya Hospitality Modern',
                    'tahun_berdiri' => '2019',
                    'alamat' => 'Jl. Senopati Raya No. 48, Kebayoran Baru, Jakarta Selatan',
                    'telepon' => '(021) 5790-4821',
                    'email' => 'hello@cremeandco.id',
                    'jam_operasional' => 'Senin – Minggu, 08.00 – 21.00 WIB',
                    'instagram' => '@cremeandco.patisserie',
                ]);

            $view->with('companyProfile', $companyProfile);
        });

        View::composer(['layouts.admin'], function ($view) {
            $unreadMessagesCount = Schema::hasTable('contact_messages')
                ? ContactMessage::where('is_read', false)->count()
                : 0;

            $view->with('unreadMessagesCount', $unreadMessagesCount);
        });
    }
}
