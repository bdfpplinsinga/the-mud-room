<?php

namespace App\Providers;

use App\Support\StudioClaims;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Statamic\Events\EntryBlueprintFound;
use Statamic\Events\FormSubmitted;
use Statamic\Events\SubmissionFinalized;
use Statamic\Facades\Icon;
use Statamic\Facades\User;

class AppServiceProvider extends ServiceProvider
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
        // Heroicons uit resources/svg voor het icoonveld in het control panel (o.a. het blok USP's & cijfers).
        Icon::register('site', resource_path('svg/icons/outline'));

        // Claims: controleren vóór het opslaan, daarna de aanvrager laten bevestigen. Zie App\Support\StudioClaims.
        Event::listen(FormSubmitted::class, function (FormSubmitted $event) {
            if ($event->submission->form()->handle() === StudioClaims::FORM) {
                StudioClaims::prepare($event->submission);
            }
        });

        Event::listen(SubmissionFinalized::class, function (SubmissionFinalized $event) {
            if ($event->submission->form()->handle() === StudioClaims::FORM && $event->submission->get('email_bevestigd') === 'nee') {
                StudioClaims::sendVerification($event->submission);
            }
        });

        // Makers bewerken hun eigen studio, maar niet de beheervelden (claim, maker-account, URL, voorbeeldpagina).
        Event::listen(EntryBlueprintFound::class, function (EntryBlueprintFound $event) {
            $user = User::current();

            if ($event->blueprint->namespace() !== 'collections.studios' || ! $user || $user->isSuper()) {
                return;
            }

            foreach (['claim', 'author', 'geclaimd_op', 'slug', 'demo'] as $handle) {
                if ($event->blueprint->hasField($handle)) {
                    $event->blueprint->ensureFieldHasConfig($handle, ['visibility' => 'read_only']);
                }
            }
        });
    }
}
