<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductExtraResource\Pages;
use App\Models\ProductExtra;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductExtraResource extends Resource
{
    protected static ?string $model = ProductExtra::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-plus-circle';

    protected static ?string $navigationLabel = 'Extras de producto';

    protected static ?string $modelLabel = 'Extra';

    protected static ?string $pluralModelLabel = 'Extras de producto';

    protected static ?int $navigationSort = 31;

    private static function productOptions(): array
    {
        return ['tpv-hosteleria' => 'TPV Hostelería'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('product')
                ->label('Producto')
                ->options(self::productOptions())
                ->required(),

            TextInput::make('name')
                ->label('Nombre del extra')
                ->required()
                ->maxLength(100),

            TextInput::make('description')
                ->label('Descripción corta (opcional)')
                ->maxLength(200),

            TextInput::make('price_purchase_label')
                ->label('Precio en compra (texto, opcional)')
                ->placeholder('+149 € + IVA')
                ->maxLength(60),

            TextInput::make('price_monthly_label')
                ->label('Precio en alquiler (texto, opcional)')
                ->placeholder('+7 €/mes + IVA')
                ->maxLength(60),

            TextInput::make('sort_order')
                ->label('Orden')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('Activo')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product')->label('Producto')->sortable()->badge(),
                TextColumn::make('sort_order')->label('Orden')->sortable(),
                TextColumn::make('name')->label('Extra')->sortable()->searchable(),
                TextColumn::make('price_purchase_label')->label('En compra')->placeholder('—'),
                TextColumn::make('price_monthly_label')->label('En alquiler')->placeholder('—'),
                IconColumn::make('is_active')->label('Activo')->boolean(),
            ])
            ->filters([
                SelectFilter::make('product')
                    ->label('Producto')
                    ->options(self::productOptions()),
            ])
            ->defaultSort('sort_order')
            ->recordAction(EditAction::class)
            ->bulkActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProductExtras::route('/'),
            'create' => Pages\CreateProductExtra::route('/create'),
            'edit'   => Pages\EditProductExtra::route('/{record}/edit'),
        ];
    }
}
