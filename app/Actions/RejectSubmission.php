<?php

namespace App\Actions;

use Statamic\Actions\Action;
use Statamic\Contracts\Forms\Submission;

/** Markeert een claim of aanmelding als afgewezen (er gaat geen mail uit). */
class RejectSubmission extends Action
{
    protected $icon = 'x';

    protected const FORMS = ['studio_claimen', 'studio_aanmelden', 'event_aanmelden'];

    public static function title()
    {
        return 'Afwijzen';
    }

    public function visibleTo($item)
    {
        return $item instanceof Submission
            && in_array($item->form()?->handle(), self::FORMS)
            && ! in_array($item->get('afhandeling'), ['goedgekeurd', 'omgezet', 'afgewezen']);
    }

    public function authorize($user, $item)
    {
        return $user->isSuper();
    }

    public function buttonText()
    {
        return 'Afwijzen|:count inzendingen afwijzen';
    }

    public function confirmationText()
    {
        return 'De inzending wordt gemarkeerd als afgewezen. Er gaat geen mail naar de inzender.|De inzendingen worden gemarkeerd als afgewezen. Er gaat geen mail naar de inzenders.';
    }

    public function run($items, $values)
    {
        $items->each(fn ($submission) => $submission->set('afhandeling', 'afgewezen')->save());

        return 'Gemarkeerd als afgewezen.';
    }
}
