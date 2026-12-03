<?php

namespace App\Filament\DeskWidgets;

use App\Models\EquipmentMaintenanceSalonRecord;
use App\Models\EquipmentMaintenanceSalonParty;
use App\Models\EquipmentMaintenanceSalonCash;
use App\Models\EquipmentMaintenanceSalonCrew;
use App\Models\EquipmentMaintenanceSalonSupply;
use App\Models\EquipmentMaintenanceSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Equipment Maintenance Salon', (string) EquipmentMaintenanceSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Equipment Maintenance Salon', (string) EquipmentMaintenanceSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Metroloft', (string) EquipmentMaintenanceSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) EquipmentMaintenanceSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Equipment Maintenance Salon', (string) EquipmentMaintenanceSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metroloft', (string) EquipmentMaintenanceSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
