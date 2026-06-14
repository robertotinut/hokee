<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TagsInput::make('features')
                    ->placeholder('Ketik fitur lalu tekan Enter')
                    ->columnSpanFull(),
                Repeater::make('variants')
                    ->relationship()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->label('Nama Paket (misal: 1 Bulan)'),
                        TextInput::make('description')
                            ->label('Deskripsi Tambahan')
                            ->placeholder('Opsional: Penjelasan fitur khusus paket ini'),
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('Rp'),
                        Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(3)
                    ->columnSpanFull()
                    ->defaultItems(1),
                Toggle::make('is_active')
                    ->required(),
                FileUpload::make('image_path')
                    ->image(),
            ]);
    }
}
