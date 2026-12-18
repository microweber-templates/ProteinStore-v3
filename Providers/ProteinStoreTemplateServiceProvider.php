<?php

namespace Templates\ProteinStore\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class ProteinStoreTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'ProteinStore';

    protected string $moduleNameLower = 'proteinstore';

    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $view->with('disable_header', true);
            $view->with('disable_footer', true);
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
