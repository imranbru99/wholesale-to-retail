<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleToRetailRecord;
use App\Models\WholesaleToRetailParty;
use App\Models\WholesaleToRetailCash;
use App\Models\WholesaleToRetailCrew;
use App\Models\WholesaleToRetailSupply;
use App\Models\WholesaleToRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale to Retail', (string) WholesaleToRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale to Retail', (string) WholesaleToRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowlane', (string) WholesaleToRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) WholesaleToRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale to Retail', (string) WholesaleToRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowlane', (string) WholesaleToRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
