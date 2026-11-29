<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Statamic\Facades\Entry;

/**
 * /agenda/{slug}/agenda.ics: één event als iCalendar-bestand, voor "Zet in je agenda".
 * Tijden staan in het CMS als Nederlandse tijd en gaan als Europe/Amsterdam mee.
 */
class AgendaIcsController extends Controller
{
    public function __invoke(string $slug)
    {
        $event = Entry::query()
            ->where('collection', 'agenda')
            ->where('slug', $slug)
            ->where('published', true)
            ->first();

        abort_unless($event && $event->get('start'), 404);

        $tz = 'Europe/Amsterdam';
        $start = Carbon::parse($event->get('start'), $tz);
        $end = $event->get('einde') ? Carbon::parse($event->get('einde'), $tz) : $start->copy()->addHours(2);

        $studio = $event->augmentedValue('studio')->value();
        $location = collect([
            $event->get('locatie') ?: $studio?->get('title'),
            $event->get('adres'),
            $event->get('plaats'),
        ])->filter()->implode(', ');

        $description = collect([
            $event->get('beschrijving'),
            $event->get('tijden') ? 'Tijden: '.$event->get('tijden') : null,
            $event->absoluteUrl(),
        ])->filter()->implode("\n\n");

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//The Mud Room//Agenda//NL',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$event->id().'@'.request()->getHost(),
            'DTSTAMP:'.now('UTC')->format('Ymd\THis\Z'),
            'DTSTART;TZID='.$tz.':'.$start->format('Ymd\THis'),
            'DTEND;TZID='.$tz.':'.$end->format('Ymd\THis'),
            'SUMMARY:'.$this->escape($event->get('title')),
            'DESCRIPTION:'.$this->escape($description),
            'LOCATION:'.$this->escape($location),
            'URL:'.$event->absoluteUrl(),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        $body = collect($lines)->map(fn ($line) => $this->fold($line))->implode("\r\n")."\r\n";

        return response($body, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$slug.'.ics"',
        ]);
    }

    private function escape(?string $value): string
    {
        return str_replace(["\\", ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\,', '\n', '\n'], (string) $value);
    }

    /** Regels langer dan 75 octets afbreken (RFC 5545), zonder een UTF-8-teken te splitsen. */
    private function fold(string $line): string
    {
        $out = '';
        $chunk = '';
        foreach (mb_str_split($line) as $char) {
            if (strlen($chunk.$char) > ($out === '' ? 75 : 74)) {
                $out .= ($out === '' ? '' : "\r\n ").$chunk;
                $chunk = '';
            }
            $chunk .= $char;
        }

        return $out === '' ? $chunk : $out."\r\n ".$chunk;
    }
}
