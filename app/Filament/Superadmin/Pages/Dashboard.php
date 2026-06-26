<?php

namespace App\Filament\Superadmin\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament-superadmin.pages.dashboard';

    protected static ?string $title = 'dashboard';

    protected static ?string $navigationLabel = 'dashboard';

    protected static ?int $navigationSort = 0;
}
