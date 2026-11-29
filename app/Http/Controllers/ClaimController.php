<?php

namespace App\Http\Controllers;

use App\Mail\ClaimBevestigd;
use App\Support\Makers;
use App\Support\StudioClaims;
use Illuminate\Support\Facades\Mail;
use Statamic\Facades\Entry;
use Statamic\Facades\Form;
use Statamic\View\View;

class ClaimController extends Controller
{
    /** /studios/{slug}/claimen: formulier "Is dit jouw studio?". */
    public function create(string $slug)
    {
        $studio = Entry::query()
            ->where('collection', 'studios')
            ->where('slug', $slug)
            ->where('published', true)
            ->first();

        abort_unless($studio, 404);
        abort_if($studio->get('demo'), 404);

        return (new View)
            ->template('studios/claimen')
            ->layout('layout')
            ->with([
                'title' => $studio->get('title').' claimen',
                'studio' => $studio,
                'geclaimd' => $studio->get('claim') === 'geclaimd',
            ]);
    }

    /** Link uit de bevestigingsmail (ondertekend, 7 dagen geldig). */
    public function verify(string $submission)
    {
        $submission = Form::find(StudioClaims::FORM)?->submission($submission);

        abort_unless($submission, 404);

        if ($submission->get('email_bevestigd') !== 'ja') {
            $submission->set('email_bevestigd', 'ja')->save();
            Mail::to(Makers::beheerder())->send(new ClaimBevestigd($submission));
        }

        return (new View)
            ->template('studios/claim_bevestigd')
            ->layout('layout')
            ->with([
                'title' => 'Claim bevestigd',
                'studio' => StudioClaims::studio($submission->get('studio')),
                'studio_naam' => $submission->get('studio_naam'),
            ]);
    }
}
