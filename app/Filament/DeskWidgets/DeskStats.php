<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalAnalyticsRecord;
use App\Models\ProfessionalAnalyticsParty;
use App\Models\ProfessionalAnalyticsCash;
use App\Models\ProfessionalAnalyticsCrew;
use App\Models\ProfessionalAnalyticsSupply;
use App\Models\ProfessionalAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Analytics', (string) ProfessionalAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Analytics', (string) ProfessionalAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Primegate', (string) ProfessionalAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) ProfessionalAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Analytics', (string) ProfessionalAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Primegate', (string) ProfessionalAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
