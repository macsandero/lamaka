<?php

namespace App\Filament\Resources\ArtWorkshopRegistrations;

use App\Filament\Resources\ArtWorkshopRegistrations\Pages\ListArtWorkshopRegistrations;
use App\Filament\Resources\ArtWorkshopRegistrations\Pages\ViewArtWorkshopRegistration;
use App\Models\ArtWorkshopRegistration;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ArtWorkshopRegistrationResource extends Resource
{
    protected static ?string $model = ArtWorkshopRegistration::class;

    protected static ?string $slug = 'laboratorio-arte';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected static string|UnitEnum|null $navigationGroup = 'Laboratorio d’arte';

    protected static ?string $navigationLabel = 'Modulo laboratorio d’arte';

    protected static ?string $modelLabel = 'registrazione';

    protected static ?string $pluralModelLabel = 'registrazioni';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('open_registration')->label('Scheda')->state(true)
                    ->icon(Heroicon::OutlinedEye)->tooltip('Apri registrazione')->hiddenFrom('md')
                    ->url(fn (ArtWorkshopRegistration $record): string => static::getUrl('view', ['record' => $record])),
                TextColumn::make('first_name')->label('Nome')->searchable()->sortable(),
                TextColumn::make('last_name')->label('Cognome')->searchable()->sortable(),
                TextColumn::make('phone')->label('Telefono')->searchable()->placeholder('—'),
                TextColumn::make('email')->label('Email')->searchable()->placeholder('—')->wrap(),
                IconColumn::make('interested_in_participating')->label('Partecipazione')->boolean(),
                IconColumn::make('available_to_collaborate')->label('Collaborazione')->boolean(),
                TextColumn::make('message')->label('Messaggio')->limit(80)->wrap()->placeholder('—')->toggleable(),
                TextColumn::make('created_at')->label('Ricevuta')
                    ->dateTime('d/m/Y H:i', timezone: 'Europe/Rome')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([ViewAction::make()]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dati della registrazione')->schema([
                TextEntry::make('first_name')->label('Nome'),
                TextEntry::make('last_name')->label('Cognome'),
                TextEntry::make('phone')->label('Telefono')->placeholder('Non indicato'),
                TextEntry::make('email')->label('Email')->placeholder('Non indicata'),
                TextEntry::make('interested_in_participating')->label('Interessato a partecipare')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sì' : 'No'),
                TextEntry::make('available_to_collaborate')->label('Disponibile a collaborare')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Sì' : 'No'),
                TextEntry::make('message')->label('Messaggio')->placeholder('Nessun messaggio')->columnSpanFull(),
                TextEntry::make('created_at')->label('Ricevuta')
                    ->dateTime('d/m/Y H:i', timezone: 'Europe/Rome')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArtWorkshopRegistrations::route('/'),
            'view' => ViewArtWorkshopRegistration::route('/{record}'),
        ];
    }
}
