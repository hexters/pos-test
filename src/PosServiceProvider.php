<?php

namespace Ifcon\Pos;

use Illuminate\Support\ServiceProvider;

class PosServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/pos.php', 'pos');
    }
}
