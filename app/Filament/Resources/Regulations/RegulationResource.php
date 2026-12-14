<?php

namespace App\Filament\Resources\Regulations;

use App\Filament\Resources\Regulations\Pages\CreateRegulation;
use App\Filament\Resources\Regulations\Pages\EditRegulation;
use App\Filament\Resources\Regulations\Pages\ListRegulations;
use App\Filament\Resources\Regulations\RelationManagers\ClaimRulesRelationManager;
use App\Filament\Resources\Regulations\Schemas\RegulationForm;
use App\Filament\Resources\Regulations\Tables\RegulationsTable;
use App\Models\Regulation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RegulationResource extends Resource
{
    protected static ?string $model = Regulation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static UnitEnum|string|null $navigationGroup = 'Regulasi & Hukum';

    protected static ?string $navigationLabel = 'Peraturan Perundangan';

    protected static ?string $modelLabel = 'Peraturan';

    protected static ?string $pluralModelLabel = 'Peraturan Perundangan';

    protected static ?string $recordTitleAttribute = 'title';

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return RegulationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegulationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ClaimRulesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRegulations::route('/'),
            'create' => CreateRegulation::route('/create'),
            'edit' => EditRegulation::route('/{record}/edit'),
        ];
    }
}
