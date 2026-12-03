<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageIntegrationRecord;
use App\Models\GarageIntegrationParty;
use App\Models\GarageIntegrationCash;
use App\Models\GarageIntegrationCrew;
use App\Models\GarageIntegrationSupply;
use App\Models\GarageIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage Integration', (string) GarageIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage Integration', (string) GarageIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetbarn', (string) GarageIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Cairo', (string) GarageIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage Integration', (string) GarageIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetbarn', (string) GarageIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live diary rows')->color('primary'),
        ];
    }
}
