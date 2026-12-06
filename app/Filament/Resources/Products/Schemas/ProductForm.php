<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Product Name')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(3),
                Select::make('category')
                    ->label('Category')
                    ->options([
                        'Coffee' => 'Coffee',
                        'Tea' => 'Tea',
                        'Pastry' => 'Pastry',
                        'Cold Drink' => 'Cold Drink',
                    ])
                    ->default('Coffee')
                    ->required(),
                TextInput::make('price')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->prefix(SiteSetting::current()->currency),
                FileUpload::make('image')
                    ->label('Product Image')
                    ->image()
                    ->directory('products')
                    ->visibility('public'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'reviewing' => 'Reviewing',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),
                Toggle::make('is_featured')
                    ->label('Featured')
                    ->default(false),
            ]);
    }
}
