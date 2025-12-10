<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();

        /**
         * ==========================================================
         *  CUSTOM LOGIN AUTHENTICATION CHECK
         *  - Cek apakah user sedang terkena banned
         * ==========================================================
         */
        Fortify::authenticateUsing(function (Request $request) {

            $user = \App\Models\User::where(
                Fortify::username(),
                $request->{Fortify::username()}
            )->first();

            /**
             * ----------------------------------------------------------
             * Cek apakah user sedang dibanned (gunakan kolom banned_until)
             * ----------------------------------------------------------
             */
            if ($user && $user->banned_until && now()->lessThan($user->banned_until)) {

                $remaining = $user->banned_until->diffForHumans();

                throw \Illuminate\Validation\ValidationException::withMessages([
                    Fortify::username() => ["Akun Anda diblokir hingga $remaining."]
                ]);
            }

            /**
             * ----------------------------------------------------------
             * Jika password benar → login
             * ----------------------------------------------------------
             */
            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }

            /**
             * ----------------------------------------------------------
             * Jika password salah → kembalikan NULL
             * ----------------------------------------------------------
             */
            return null;
        });
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn () => view('livewire.auth.login'));
        Fortify::verifyEmailView(fn () => view('livewire.auth.verify-email'));
        Fortify::twoFactorChallengeView(fn () => view('livewire.auth.two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => view('livewire.auth.confirm-password'));
        Fortify::registerView(fn () => view('livewire.auth.register'));
        Fortify::resetPasswordView(fn () => view('livewire.auth.reset-password'));
        Fortify::requestPasswordResetLinkView(fn () => view('livewire.auth.forgot-password'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {

            $throttleKey = Str::transliterate(
                Str::lower($request->input(Fortify::username())) . '|' . $request->ip()
            );

            /**
             * ==========================================================
             * LOGIN RATE LIMIT
             * - 3x gagal dalam 15 menit → trigger Lockout event
             * - Listener akan mengisi kolom banned_until
             * ==========================================================
             */
            return [
                Limit::perMinutes(15, 3)->by($throttleKey),
            ];
        });
    }
}
