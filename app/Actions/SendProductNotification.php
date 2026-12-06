<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\SiteSetting;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class SendProductNotification
{
    public function execute(Product $product, string $type = 'status'): void
    {
        if (! SiteSetting::current()->product_notifications_enabled) {
            return;
        }

        $recipient = auth()->user();

        $notification = Notification::make()
            ->title($this->getTitle($product, $type))
            ->body($this->getBody($product, $type))
            ->icon($this->getIcon($product, $type))
            ->color($this->getColor($product, $type))
            ->actions([
                Action::make('view')
                    ->label('View Product')
                    ->url(route('filament.admin.resources.products.view', $product))
                    ->markAsRead(),
            ]);

        $notification->sendToDatabase($recipient, isEventDispatched: true);
    }

    private function getTitle(Product $product, string $type): string
    {
        return match ($type) {
            'status' => match ($product->status) {
                'draft' => 'Product Draft Created',
                'reviewing' => 'Product Under Review',
                'published' => 'Product Published Successfully',
                default => 'Product Status Updated',
            },
            'featured' => $product->is_featured
                ? 'Product Featured'
                : 'Product No Longer Featured',
            default => 'Product Notification',
        };
    }

    private function getBody(Product $product, string $type): string
    {
        return match ($type) {
            'status' => "The product \"{$product->name}\" status is now {$product->status}.",
            'featured' => $product->is_featured
                ? "The product \"{$product->name}\" has been marked as featured."
                : "The product \"{$product->name}\" is no longer featured.",
            default => "A change has been made to \"{$product->name}\".",
        };
    }

    private function getIcon(Product $product, string $type): string
    {
        return match ($type) {
            'status' => match ($product->status) {
                'draft' => 'heroicon-o-pencil',
                'reviewing' => 'heroicon-o-clock',
                'published' => 'heroicon-o-check-circle',
                default => 'heroicon-o-information-circle',
            },
            'featured' => $product->is_featured
                ? 'heroicon-o-star'
                : 'heroicon-o-x-circle',
            default => 'heroicon-o-bell',
        };
    }

    private function getColor(Product $product, string $type): string
    {
        return match ($type) {
            'status' => match ($product->status) {
                'draft' => 'info',
                'reviewing' => 'warning',
                'published' => 'success',
                default => 'gray',
            },
            'featured' => $product->is_featured
                ? 'warning'
                : 'gray',
            default => 'info',
        };
    }
}
