<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateBranch extends CreateRecord
{
    protected static string $resource = BranchResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        $status = $this->record->status;

        $icon = match ($status) {
            'active' => 'heroicon-o-building-storefront',
            'inactive' => 'heroicon-o-lock-closed',
            default => 'heroicon-o-bell',
        };

        return Notification::make()
            ->success()
            ->title('New Branch Registered')
            ->body("Branch '{$this->record->name}' is now set to {$status}.")
            ->icon($icon)
            ->iconColor('success');
    }
}
