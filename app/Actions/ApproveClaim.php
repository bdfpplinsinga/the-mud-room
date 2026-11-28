<?php

namespace App\Actions;

use App\Support\Makers;
use App\Support\StudioClaims;
use Statamic\Actions\Action;
use Statamic\Contracts\Forms\Submission;

/**
 * Actie op inzendingen van "Studio claimen": koppelt de studio aan de aanvrager.
 * Maakt (zo nodig) een account met de rol maker, zet de studio op geclaimd en stuurt een welkomstmail.
 */
class ApproveClaim extends Action
{
    protected $icon = 'checkmark';

    public static function title()
    {
        return 'Claim goedkeuren';
    }

    public function visibleTo($item)
    {
        return $item instanceof Submission
            && $item->form()?->handle() === StudioClaims::FORM
            && $item->get('afhandeling') !== 'goedgekeurd';
    }

    public function authorize($user, $item)
    {
        return $user->isSuper();
    }

    public function buttonText()
    {
        return 'Goedkeuren|:count claims goedkeuren';
    }

    public function confirmationText()
    {
        return 'De aanvrager krijgt een account voor deze studio en een mail om in te loggen.|De aanvragers krijgen een account voor hun studio en een mail om in te loggen.';
    }

    public function warningText()
    {
        return 'Controleer eerst of het e-mailadres bevestigd is en bij de studio hoort.';
    }

    public function run($items, $values)
    {
        $done = [];
        $skipped = [];

        foreach ($items as $submission) {
            $studio = StudioClaims::studio($submission->get('studio'));

            if (! $studio || ! $submission->get('email')) {
                $skipped[] = $submission->get('studio_naam') ?: $submission->id();

                continue;
            }

            $user = Makers::account($submission->get('email'), $submission->get('name'));
            Makers::koppel($studio, $user);
            Makers::stuurWelkom($user, $studio);

            $submission->set('afhandeling', 'goedgekeurd')->save();
            $done[] = $studio->get('title');
        }

        $message = $done ? 'Goedgekeurd: '.implode(', ', $done).'.' : '';

        if ($skipped) {
            $message .= ' Overgeslagen (studio niet gevonden): '.implode(', ', $skipped).'.';
        }

        return trim($message);
    }
}
