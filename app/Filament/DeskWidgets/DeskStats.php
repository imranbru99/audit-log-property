<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogPropertyRecord;
use App\Models\AuditLogPropertyParty;
use App\Models\AuditLogPropertyCash;
use App\Models\AuditLogPropertyCrew;
use App\Models\AuditLogPropertySupply;
use App\Models\AuditLogPropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Property', (string) AuditLogPropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Property', (string) AuditLogPropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanterntable', (string) AuditLogPropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) AuditLogPropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Property', (string) AuditLogPropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanterntable', (string) AuditLogPropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
