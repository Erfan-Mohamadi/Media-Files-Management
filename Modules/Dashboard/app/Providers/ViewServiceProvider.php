<?php

namespace Modules\Dashboard\Providers;

use Illuminate\Support\Facades\View as FacadeView;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;
use Modules\Core\Helpers\Helper;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Compose to both master and sidebar views
        FacadeView::composer(
            ['core::layouts._sidebar'],
            function (View $view) {
                $logo = Helper::setting('logo');
                $view->with(compact('logo'));
            }
        );
        FacadeView::composer(
            ['core::layouts.master'],
            function (View $view) {
                $app_name = Helper::setting('app_name');
                $view->with(compact('app_name'));
            }
        );
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
