<?php

namespace App\Filament\Resources\CannedResponses;

use App\Filament\Resources\CannedResponses\Pages\CreateCannedResponse;
use App\Filament\Resources\CannedResponses\Pages\EditCannedResponse;
use App\Filament\Resources\CannedResponses\Pages\ListCannedResponses;
use App\Filament\Resources\CannedResponses\Schemas\CannedResponseForm;
use App\Filament\Resources\CannedResponses\Tables\CannedResponsesTable;
use App\Models\CannedResponse;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class CannedResponseResource extends Resource
{
    protected static ?string $model = CannedResponse::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static UnitEnum|string|null $navigationGroup = 'Konsultasi & Layanan';

    protected static ?string $navigationLabel = 'Balasan Siap Pakai';

    protected static ?string $modelLabel = 'Templat Balasan';

    protected static ?string $pluralModelLabel = 'Balasan Siap Pakai';

    protected static ?string $recordTitleAttribute = 'title';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (! $user || ! $user->is_active) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isSuperAdmin()) {
            return $query;
        }

        // Petugas dan branch admin dapat melihat templat kantornya sendiri atau templat nasional
        return $query->where(function ($q) use ($user) {
            $q->where('office_id', $user->office_id)
                ->orWhereNull('office_id');
        });
    }

    public static function form(Schema $schema): Schema
    {
        return CannedResponseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CannedResponsesTable::configure($table);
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
            'index' => ListCannedResponses::route('/'),
            'create' => CreateCannedResponse::route('/create'),
            'edit' => EditCannedResponse::route('/{record}/edit'),
        ];
    }
}
