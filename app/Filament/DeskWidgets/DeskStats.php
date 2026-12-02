<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailControlPanelRecord;
use App\Models\RetailControlPanelParty;
use App\Models\RetailControlPanelCash;
use App\Models\RetailControlPanelCrew;
use App\Models\RetailControlPanelSupply;
use App\Models\RetailControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Control Panel', (string) RetailControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Control Panel', (string) RetailControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftworks', (string) RetailControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) RetailControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Control Panel', (string) RetailControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftworks', (string) RetailControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
