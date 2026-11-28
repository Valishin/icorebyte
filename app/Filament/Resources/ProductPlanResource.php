<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductPlanResource\Pages;
use App\Models\ProductPlan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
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

class ProductPlanResource extends Resource
{
    protected static ?string $model = ProductPlan::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-currency-euro';

    protected static ?string $navigationLabel = 'Planes de producto';

    protected static ?string $modelLabel = 'Plan';

    protected static ?string $pluralModelLabel = 'Planes de producto';

    protected static ?int $navigationSort = 30;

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
                ->label('Nombre del plan')
                ->required()
                ->maxLength(100),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(100),

            TextInput::make('price_monthly_label')
                ->label('Precio mensual (texto)')
                ->required()
                ->placeholder('39,99 €/mes + IVA')
                ->maxLength(100),

            TextInput::make('price_setup_label')
                ->label('Importe pago inicial (p. ej. "125 €")')
                ->placeholder('125 €')
                ->maxLength(100),

            TextInput::make('annual_price')
                ->label('Precio anual (€, número entero, vacío = sin pago anual)')
                ->numeric()
                ->minValue(0),

            TextInput::make('annual_note')
                ->label('Nota pago anual (p. ej. "2 meses gratis")')
                ->placeholder('2 meses gratis')
                ->maxLength(100),

            TextInput::make('annual_commitment_note')
                ->label('Nota permanencia anual (p. ej. "Permanencia 24 meses (2 pagos anuales)")')
                ->placeholder('Permanencia 24 meses (2 pagos anuales)')
                ->maxLength(200),

            TextInput::make('setup_label')
                ->label('Etiqueta pago inicial (p. ej. "Pago inicial")')
                ->placeholder('Pago inicial')
                ->maxLength(60),

            Textarea::make('setup_description')
                ->label('Descripción pago inicial (qué incluye)')
                ->placeholder('Instalación en tu equipo, configuración de impresoras…')
                ->rows(2)
                ->maxLength(300),

            TextInput::make('contract_months')
                ->label('Meses de permanencia (0 = sin permanencia)')
                ->numeric()
                ->minValue(0)
                ->default(0),

            TextInput::make('cta_label')
                ->label('Texto del botón')
                ->default('Me interesa')
                ->maxLength(60),

            Textarea::make('contact_message')
                ->label('Mensaje WhatsApp personalizado (opcional)')
                ->helperText('Vacío → se genera automáticamente con el nombre y precio del plan.')
                ->rows(3)
                ->maxLength(500),

            TextInput::make('sort_order')
                ->label('Orden')
                ->numeric()
                ->default(0),

            Toggle::make('is_featured')
                ->label('Destacado'),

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
                TextColumn::make('name')->label('Plan')->sortable()->searchable(),
                TextColumn::make('price_monthly_label')->label('Precio mensual'),
                TextColumn::make('price_setup_label')->label('Pago inicial')->placeholder('—'),
                TextColumn::make('setup_label')->label('Etiqueta inicio')->placeholder('—'),
                TextColumn::make('contract_months')->label('Permanencia')
                    ->formatStateUsing(fn ($state) => $state ? "{$state} meses" : 'Sin permanencia'),
                IconColumn::make('is_featured')->label('Destacado')->boolean(),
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
            'index'  => Pages\ListProductPlans::route('/'),
            'create' => Pages\CreateProductPlan::route('/create'),
            'edit'   => Pages\EditProductPlan::route('/{record}/edit'),
        ];
    }
}
