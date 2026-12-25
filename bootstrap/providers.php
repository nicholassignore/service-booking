<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\ManagePanelProvider;
use App\Providers\FortifyServiceProvider;

return [
    AppServiceProvider::class,
    ManagePanelProvider::class,
    FortifyServiceProvider::class,
];
