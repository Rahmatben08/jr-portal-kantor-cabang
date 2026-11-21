<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\UserRole;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email Dinas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role')
                    ->label('Peran Akses')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof UserRole ? $state->label() : (UserRole::tryFrom($state)?->label() ?? $state))
                    ->color(fn ($state): string => match ($state instanceof UserRole ? $state : UserRole::tryFrom($state)) {
                        UserRole::SuperAdmin => 'danger',
                        UserRole::BranchAdmin => 'warning',
                        UserRole::Officer => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('office.name')
                    ->label('Kantor Cabang')
                    ->placeholder('Kantor Pusat (Semua Kantor)')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('last_login_at')
                    ->label('Login Terakhir')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->placeholder('Belum pernah')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Peran Akses')
                    ->options([
                        UserRole::SuperAdmin->value => UserRole::SuperAdmin->label(),
                        UserRole::BranchAdmin->value => UserRole::BranchAdmin->label(),
                        UserRole::Officer->value => UserRole::Officer->label(),
                    ])
                    ->visible(fn () => auth()->user()?->isSuperAdmin()),

                SelectFilter::make('office_id')
                    ->label('Kantor Cabang')
                    ->relationship('office', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->isSuperAdmin()),

                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Hanya Akun Aktif')
                    ->falseLabel('Hanya Akun Nonaktif'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
