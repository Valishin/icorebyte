<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteBannerResource\Pages;
use App\Models\SiteBanner;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteBannerResource extends Resource
{
    protected static ?string $model = SiteBanner::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationLabel = 'Banner web';

    protected static ?string $modelLabel = 'Banner';

    protected static ?string $pluralModelLabel = 'Banners';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([

            Radio::make('type')
                ->label('Tipo de banner')
                ->options([
                    'fixed' => 'Banner fijo (barra superior)',
                    'modal' => 'Banner modal (ventana emergente)',
                ])
                ->default('fixed')
                ->required()
                ->live()
                ->columnSpanFull(),

            Toggle::make('is_enabled')
                ->label('Activo')
                ->helperText('Desactívalo para ocultar el banner sin borrarlo. Si configuras una activación automática, se ignorará este ajuste cuando llegue la fecha.')
                ->default(true)
                ->columnSpanFull(),

            DateTimePicker::make('scheduled_at')
                ->label('Activación automática')
                ->nullable()
                ->helperText('Opcional: el banner se activará automáticamente en esta fecha y hora, aunque esté desactivado manualmente.')
                ->columnSpanFull(),

            TextInput::make('title')
                ->label('Título')
                ->required(fn (Get $get) => $get('type') === 'fixed')
                ->maxLength(150)
                ->placeholder('Ej: 20% dto. en cambio de pantalla para iPhone'),

            TextInput::make('description')
                ->label('Texto / Subtexto')
                ->maxLength(500)
                ->placeholder('Ej: iPhone 11, 12, 13, 14, 15 · Solo este mes')
                ->helperText(fn (Get $get) => $get('type') === 'fixed'
                    ? 'Se oculta en pantallas pequeñas.'
                    : 'Texto que aparece bajo el título en el modal.'),

            Placeholder::make('image_current')
                ->label('Imagen actual')
                ->content(fn (?SiteBanner $record): HtmlString => $record?->image
                    ? new HtmlString('<img src="' . Storage::disk('public')->url($record->image) . '" style="max-height:200px;border-radius:8px;display:block;">')
                    : new HtmlString('<span style="color:#9ca3af;font-size:.875rem">Sin imagen</span>')
                )
                ->columnSpanFull()
                ->visible(fn (Get $get) => $get('type') === 'modal'),

            Toggle::make('_delete_image')
                ->label('Eliminar imagen actual')
                ->live()
                ->dehydrated(false)
                ->visible(fn (Get $get, ?SiteBanner $record) => $get('type') === 'modal' && filled($record?->image)),

            FileUpload::make('image')
                ->label(fn (?SiteBanner $record) => $record?->image ? 'Subir nueva imagen (reemplaza la actual)' : 'Imagen del modal')
                ->image()
                ->disk('public')
                ->directory('banners')
                ->required(fn (Get $get, ?SiteBanner $record) => $get('type') === 'modal' && empty($record?->image))
                ->afterStateHydrated(fn (FileUpload $component) => $component->state(null))
                ->dehydrated(fn ($state): bool => filled($state))
                ->columnSpanFull()
                ->visible(fn (Get $get, ?SiteBanner $record) => $get('type') === 'modal' && (!$record?->image || true)),

            TextInput::make('cta_label')
                ->label('Texto del botón')
                ->maxLength(60)
                ->placeholder('Ej: Pedir cita'),

            TextInput::make('cta_link')
                ->label('Enlace del botón')
                ->maxLength(500)
                ->placeholder('Ej: /reparaciones  o  https://…')
                ->helperText('URL completa o ancla (#contacto). Deja vacío para no mostrar botón.'),

            DateTimePicker::make('active_from')
                ->label('Mostrar desde')
                ->nullable()
                ->helperText('Deja vacío para que empiece de inmediato.'),

            DateTimePicker::make('active_until')
                ->label('Mostrar hasta')
                ->nullable()
                ->helperText('Deja vacío para que no expire nunca.'),

            TextInput::make('delay_seconds')
                ->label('Retraso de aparición (segundos)')
                ->numeric()
                ->default(3)
                ->minValue(0)
                ->maxValue(30)
                ->suffix('seg')
                ->helperText('Tiempo que espera tras cargar la página antes de mostrarse.')
                ->visible(fn (Get $get) => $get('type') === 'modal'),

            Select::make('show_frequency')
                ->label('¿Con qué frecuencia se muestra?')
                ->options([
                    'once'    => 'Una vez (no vuelve a aparecer aunque recargues)',
                    'session' => 'Una vez por sesión (vuelve al abrir nueva pestaña)',
                    'always'  => 'Siempre (cada vez que se carga la página)',
                ])
                ->default('once')
                ->required()
                ->helperText('Controla cuándo se vuelve a mostrar el modal.')
                ->visible(fn (Get $get) => $get('type') === 'modal'),

            Select::make('show_pages')
                ->label('¿En qué páginas aparece?')
                ->options([
                    'all'  => 'En todas las páginas',
                    'home' => 'Solo en la página de inicio',
                ])
                ->default('all')
                ->required()
                ->visible(fn (Get $get) => $get('type') === 'modal'),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('')
                    ->disk('public')
                    ->width(48)
                    ->height(32)
                    ->defaultImageUrl(null),

                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'fixed' => 'Fijo',
                        'modal' => 'Modal',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'fixed' => 'info',
                        'modal' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('description')
                    ->label('Subtexto')
                    ->limit(50)
                    ->placeholder('—'),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->state(function (SiteBanner $record): string {
                        $now = now();
                        if ($record->active_until && $record->active_until < $now) {
                            return 'Expirado';
                        }
                        if ($record->scheduled_at && $record->scheduled_at > $now) {
                            return 'Programado';
                        }
                        if ($record->scheduled_at && $record->scheduled_at <= $now) {
                            return 'Activo';
                        }
                        if (! $record->is_enabled) {
                            return 'Desactivado';
                        }
                        if ($record->active_from && $record->active_from > $now) {
                            return 'Programado';
                        }
                        return 'Activo';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Activo'      => 'success',
                        'Programado'  => 'info',
                        'Expirado'    => 'gray',
                        'Desactivado' => 'danger',
                        default       => 'gray',
                    }),

                TextColumn::make('active_from')
                    ->label('Desde')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Inmediato')
                    ->sortable(),

                TextColumn::make('active_until')
                    ->label('Hasta')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Sin expiración')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([EditAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSiteBanners::route('/'),
            'create' => Pages\CreateSiteBanner::route('/create'),
            'edit'   => Pages\EditSiteBanner::route('/{record}/edit'),
        ];
    }
}
