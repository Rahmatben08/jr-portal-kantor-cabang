<?php

namespace App\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    protected string $view = 'filament.pages.auth.login';

    protected static string $layout = 'filament.pages.auth.login-layout';

    #[Unexposed]
    public function isChallengingMultiFactor(): bool
    {
        return filled($this->userUndertakingMultiFactorAuthentication);
    }

    #[Unexposed]
    public function isUsingAppRecoveryCode(): bool
    {
        return (bool) data_get($this->data, 'multiFactor.app.useRecoveryCode', false);
    }

    #[Exposed]
    public function useAppRecoveryCode(): void
    {
        if (! $this->isChallengingMultiFactor()) {
            return;
        }

        data_set($this->data, 'multiFactor.app.useRecoveryCode', true);
    }

    #[Unexposed]
    public function getMultiFactorChallengeFormContentComponent(): Component
    {
        return Form::make([
            EmbeddedSchema::make('multiFactorChallengeForm'),
            SchemaView::make('filament.pages.auth.partials.totp-countdown')
                ->visible(fn (): bool => ! $this->isUsingAppRecoveryCode()),
        ])
            ->id('multiFactorChallengeForm')
            ->livewireSubmitHandler('authenticate')
            ->footer([
                Actions::make($this->getMultiFactorChallengeFormActions())
                    ->alignment($this->getMultiFactorChallengeFormActionsAlignment())
                    ->fullWidth($this->hasFullWidthMultiFactorChallengeFormActions()),
            ])
            ->visible(fn (): bool => filled($this->userUndertakingMultiFactorAuthentication));
    }

    #[Unexposed]
    public function hasLogo(): bool
    {
        return false;
    }

    #[Unexposed]
    public function getTitle(): string|Htmlable
    {
        if ($this->isChallengingMultiFactor()) {
            return 'Verifikasi dua langkah';
        }

        return 'Masuk ke Panel Staf Cabang';
    }

    #[Unexposed]
    public function getHeading(): string|Htmlable|null
    {
        if ($this->isChallengingMultiFactor()) {
            return 'Verifikasi dua langkah';
        }

        return 'Masuk ke Panel Staf Cabang';
    }

    #[Unexposed]
    public function getSubheading(): string|Htmlable|null
    {
        if ($this->isChallengingMultiFactor()) {
            return 'Untuk masuk ke portal staf kantor cabang, masukkan kode 6 digit dari Google Authenticator atau Microsoft Authenticator di ponsel Anda.';
        }

        return 'Silakan masuk dengan akun resmi Jasa Raharja.';
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('NIP atau email resmi')
            ->placeholder('staf.palembang@jasaraharja.co.id')
            ->email()
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Kata sandi')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->autocomplete('current-password')
            ->required();
    }

    protected function getRememberFormComponent(): Component
    {
        return Checkbox::make('remember')
            ->label('Tetap masuk selama 8 jam di perangkat kerja ini');
    }

    protected function getAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Masuk ke panel')
            ->submit('authenticate');
    }

    protected function getMultiFactorAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Verifikasi dan masuk')
            ->submit('authenticate');
    }
}
