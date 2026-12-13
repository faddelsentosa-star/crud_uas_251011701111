<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Dessert;
use App\Models\User;
use Database\Seeders\DessertSeeder;
use Illuminate\Support\Facades\Artisan;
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

            if (!$this->app->runningInConsole()) {
                static $dbBootstrapped = false;
                if (!$dbBootstrapped) {
                    $dbBootstrapped = true;
                    try {
                        if (!Schema::hasTable('desserts') || !Schema::hasTable('api_tokens') || !Schema::hasTable('company_profiles') || !Schema::hasColumn('desserts', 'badge_label')) {
                            Artisan::call('migrate', ['--force' => true]);
                        }
                        if (Schema::hasTable('users') && User::query()->count() === 0) {
                            Artisan::call('db:seed', ['--force' => true]);
                        } elseif (Schema::hasTable('desserts') && (Dessert::query()->count() < 12 || Dessert::query()->whereNull('badge_label')->exists())) {
                            Artisan::call('db:seed', ['--class' => DessertSeeder::class, '--force' => true]);
                        }
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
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
