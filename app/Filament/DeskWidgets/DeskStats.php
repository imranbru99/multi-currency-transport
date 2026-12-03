<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiCurrencyTransportRecord;
use App\Models\MultiCurrencyTransportParty;
use App\Models\MultiCurrencyTransportCash;
use App\Models\MultiCurrencyTransportCrew;
use App\Models\MultiCurrencyTransportSupply;
use App\Models\MultiCurrencyTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Currency Transport', (string) MultiCurrencyTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Currency Transport', (string) MultiCurrencyTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Sableline', (string) MultiCurrencyTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) MultiCurrencyTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Currency Transport', (string) MultiCurrencyTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sableline', (string) MultiCurrencyTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
