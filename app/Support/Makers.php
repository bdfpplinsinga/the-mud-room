<?php

namespace App\Support;

use App\Mail\WelkomMaker;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Statamic\Auth\Passwords\PasswordReset;
use Statamic\Contracts\Auth\User as UserContract;
use Statamic\Contracts\Entries\Entry as EntryContract;
use Statamic\Facades\GlobalSet;
use Statamic\Facades\User;

/**
 * Makers (eigenaren van een studio) en hun account.
 *
 * Een maker is een Statamic-gebruiker met de rol `maker`. Die rol mag studio's bewerken, maar niet
 * die van andere auteurs: de maker is daarom de `author` van zijn eigen studio-entry.
 */
class Makers
{
    public const ROLE = 'maker';

    /** Zoekt de gebruiker bij dit e-mailadres of maakt hem aan (met de rol maker). */
    public static function account(string $email, ?string $name = null): UserContract
    {
        $email = Str::lower(trim($email));

        if ($user = User::findByEmail($email)) {
            if (! $user->isSuper() && ! $user->hasRole(self::ROLE)) {
                $user->assignRole(self::ROLE)->save();
            }

            return $user;
        }

        $user = User::make()->email($email)->assignRole(self::ROLE);

        if ($name) {
            $user->set('name', $name);
        }

        $user->save();

        return $user;
    }

    /** Koppelt de studio aan de maker: auteur, claim geclaimd en datum. */
    public static function koppel(EntryContract $studio, UserContract $user): void
    {
        $studio
            ->set('author', $user->id())
            ->set('claim', 'geclaimd')
            ->set('geclaimd_op', Carbon::now()->format('Y-m-d'))
            ->save();
    }

    /**
     * Stuurt de maker een welkomstmail. Zonder wachtwoord bevat de mail een link om er een in te
     * stellen (activatielink, 3 dagen geldig); met wachtwoord een link naar het inlogscherm.
     */
    public static function stuurWelkom(UserContract $user, EntryContract $studio): void
    {
        $url = $user->password()
            ? cp_route('index')
            : PasswordReset::url($user->generateActivateAccountToken(), PasswordReset::BROKER_ACTIVATIONS);

        Mail::to($user->email())->send(new WelkomMaker($user, $studio, $url, ! $user->password()));
    }

    /** E-mailadres van de beheerder (Bedrijfsgegevens), anders het afzenderadres. */
    public static function beheerder(): string
    {
        return GlobalSet::findByHandle('company')?->inDefaultSite()?->get('email')
            ?: config('mail.from.address');
    }
}
