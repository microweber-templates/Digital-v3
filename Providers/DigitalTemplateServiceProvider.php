<?php

namespace Templates\Digital\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class DigitalTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Digital';

    protected string $moduleNameLower = 'digital';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
