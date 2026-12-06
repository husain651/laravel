<?php

namespace App\Filament\Resources\Products\Pages;

use App\Actions\SendProductNotification;
use App\Models\SiteSetting;
use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextEntry::make('name')->label('Product Name'),
                TextEntry::make('description')->label('Description'),
                TextEntry::make('price')->label('Price')->money(SiteSetting::current()->currency),
                IconEntry::make('status')
                    ->label('Status')
                    ->icon(fn (string $state): Heroicon => match ($state) {
                        'draft' => Heroicon::OutlinedPencil,
                        'reviewing' => Heroicon::OutlinedClock,
                        'published' => Heroicon::OutlinedCheckCircle,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'info',
                        'reviewing' => 'warning',
                        'published' => 'success',
                        default => 'gray',
                    }),
                IconEntry::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedCheckBadge)
                    ->falseIcon(Heroicon::OutlinedXMark)
                    ->trueColor('success')
                    ->falseColor('gray'),
            ]);
    }

    protected function afterSave(): void
    {
        $originalStatus = $this->record->getOriginal('status');
        $originalFeatured = $this->record->getOriginal('is_featured');

        if ($originalStatus !== $this->record->status) {
            (new SendProductNotification)->execute($this->record, 'status');
        }

        if ($originalFeatured !== $this->record->is_featured) {
            (new SendProductNotification)->execute($this->record, 'featured');
        }
    }
}
