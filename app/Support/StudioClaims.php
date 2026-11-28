<?php

namespace App\Support;

use App\Mail\BevestigClaim;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Statamic\Contracts\Entries\Entry as EntryContract;
use Statamic\Contracts\Forms\Submission;
use Statamic\Facades\Entry;

/**
 * Claims op een bestaande (ongeclaimde) studio, via het formulier `studio_claimen`.
 *
 * 1. Bij het versturen controleren we of de studio bestaat en nog niet geclaimd is, en of het
 *    e-mailadres bij de studio lijkt te horen (zelfde domein als de website, of het adres staat in
 *    de lijst met adressen van studiowebsites, zie STUDIO_EMAILS_CSV).
 * 2. De aanvrager krijgt een mail met een link om het e-mailadres te bevestigen.
 * 3. De beheerder keurt de claim goed in het control panel (actie "Claim goedkeuren").
 */
class StudioClaims
{
    public const FORM = 'studio_claimen';

    public static function studio(?string $id): ?EntryContract
    {
        $studio = $id ? Entry::find($id) : null;

        return $studio && $studio->collectionHandle() === 'studios' ? $studio : null;
    }

    /** Controleert de claim en vult de interne velden. Gooit een ValidationException als de claim niet kan. */
    public static function prepare(Submission $submission): void
    {
        $studio = static::studio($submission->get('studio'));

        if (! $studio || ! $studio->published()) {
            throw ValidationException::withMessages(['studio' => 'Deze studio kunnen we niet vinden. Zoek je studio op en probeer het opnieuw.']);
        }

        if ($studio->get('claim') === 'geclaimd') {
            throw ValidationException::withMessages(['studio' => 'Deze studio is al geclaimd. Klopt dat niet? Neem dan contact met ons op.']);
        }

        $email = Str::lower(trim((string) $submission->get('email')));

        $submission
            ->set('email', $email)
            ->set('studio_naam', $studio->get('title'))
            ->set('domein_klopt', static::domainMatches($email, $studio->get('website')) ? 'ja' : 'nee')
            ->set('adres_op_website', static::listedOnWebsite($email, $studio))
            ->set('email_bevestigd', 'nee')
            ->set('afhandeling', 'open');
    }

    /** Stuurt de aanvrager de link om het e-mailadres te bevestigen. */
    public static function sendVerification(Submission $submission): void
    {
        $url = URL::temporarySignedRoute('claim.verify', now()->addDays(7), ['submission' => $submission->id()]);

        Mail::to($submission->get('email'))->send(new BevestigClaim($submission, $url));
    }

    /** Is het e-maildomein gelijk aan (of een subdomein van) het domein van de website? */
    public static function domainMatches(string $email, ?string $website): bool
    {
        $domain = Str::contains($email, '@') ? Str::after($email, '@') : null;
        $host = static::normalizeUrl($website);

        if (! $domain || ! $host) {
            return false;
        }

        return $domain === $host || Str::endsWith($domain, '.'.$host) || Str::endsWith($host, '.'.$domain);
    }

    /**
     * Staat het adres in de lijst met e-mailadressen die we op studiowebsites vonden?
     * De lijst staat bewust buiten de site en git (AVG); het pad komt uit STUDIO_EMAILS_CSV.
     * Antwoord: ja, nee of onbekend (geen lijst, of de studio staat er niet in).
     */
    public static function listedOnWebsite(string $email, EntryContract $studio): string
    {
        $rows = static::emailList();

        if ($rows === null) {
            return 'onbekend';
        }

        $website = static::normalizeUrl($studio->get('website'));
        $title = Str::lower(trim((string) $studio->get('title')));

        $row = collect($rows)->first(fn ($row) => ($website && static::normalizeUrl($row['Website'] ?? null) === $website)
            || Str::lower(trim($row['Studio'] ?? '')) === $title);

        if (! $row) {
            return 'onbekend';
        }

        $known = collect(preg_split('/[\s,;]+/', ($row['E-mail'] ?? '').' '.($row['Andere adressen'] ?? '')))
            ->map(fn ($address) => Str::lower(trim($address)))
            ->filter();

        if ($known->isEmpty()) {
            return 'onbekend';
        }

        return $known->contains($email) ? 'ja' : 'nee';
    }

    protected static function emailList(): ?array
    {
        $path = config('services.mudroom.studio_emails_csv');

        if (! $path) {
            return null;
        }

        if (! Str::startsWith($path, '/')) {
            $path = base_path($path);
        }

        if (! is_readable($path) || ! ($handle = fopen($path, 'r'))) {
            return null;
        }

        $header = fgetcsv($handle, null, ';', '"', '');
        $rows = [];

        while ($header && ($line = fgetcsv($handle, null, ';', '"', '')) !== false) {
            if (count($line) === count($header)) {
                $rows[] = array_combine($header, $line);
            }
        }

        fclose($handle);

        return $rows;
    }

    protected static function normalizeUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $url = trim($url);
        $host = parse_url(preg_match('#^https?://#i', $url) ? $url : 'https://'.$url, PHP_URL_HOST);

        return $host ? Str::lower(preg_replace('/^www\./i', '', $host)) : null;
    }
}
