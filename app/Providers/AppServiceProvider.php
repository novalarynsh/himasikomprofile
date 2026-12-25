<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\Storage\CloudinaryFilesystemAdapter;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || isset($_ENV['VERCEL']) || getenv('VERCEL')) {
            URL::forceScheme('https');
        }

        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        Storage::extend('cloudinary', function ($app, array $config) {
            $adapter = new CloudinaryFilesystemAdapter($config);

            return new FilesystemAdapter(
                new Filesystem($adapter, $config),
                $adapter,
                $config
            );
        });

        // Share public settings globally across all views (cached inside Setting::getAllPublic)
        View::composer('*', function ($view) {
            try {
                $settings = Setting::getAllPublic();
            } catch (\Throwable) {
                $settings = [];
            }

            $view->with('globalSettings', $settings);
        });

        Blade::directive('setting', function ($key) {
            return "<?php echo e(\\App\\Models\\Setting::getValue({$key})); ?>";
        });
    }
}
