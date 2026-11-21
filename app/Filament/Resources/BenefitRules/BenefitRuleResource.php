<?php

namespace App\Filament\Resources\BenefitRules;

use App\Filament\Resources\BenefitRules\Pages\CreateBenefitRule;
use App\Filament\Resources\BenefitRules\Pages\EditBenefitRule;
use App\Filament\Resources\BenefitRules\Pages\ListBenefitRules;
use App\Filament\Resources\BenefitRules\Schemas\BenefitRuleForm;
use App\Filament\Resources\BenefitRules\Tables\BenefitRulesTable;
use App\Models\BenefitRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BenefitRuleResource extends Resource
{
    protected static ?string $model = BenefitRule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static UnitEnum|string|null $navigationGroup = 'Regulasi & Hukum';

    protected static ?string $navigationLabel = 'Besaran Santunan';

    protected static ?string $modelLabel = 'Aturan Santunan';

    protected static ?string $pluralModelLabel = 'Besaran Santunan';

    protected static ?string $recordTitleAttribute = 'name';

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return BenefitRuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BenefitRulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBenefitRules::route('/'),
            'create' => CreateBenefitRule::route('/create'),
            'edit' => EditBenefitRule::route('/{record}/edit'),
        ];
    }
}
