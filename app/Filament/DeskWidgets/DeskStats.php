<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessIntegrationRecord;
use App\Models\BusinessIntegrationParty;
use App\Models\BusinessIntegrationCash;
use App\Models\BusinessIntegrationCrew;
use App\Models\BusinessIntegrationSupply;
use App\Models\BusinessIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Integration', (string) BusinessIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Integration', (string) BusinessIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardpoint', (string) BusinessIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) BusinessIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Integration', (string) BusinessIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardpoint', (string) BusinessIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
