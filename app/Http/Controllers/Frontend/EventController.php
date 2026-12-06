<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;


class EventController extends Controller
{
    /**
     * عرض تفاصيل الفعالية.
     */
    public function show(Event $event)
    {
        $event->load([
            'city',
            'venue',
            'images',
            'ticketTypes' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('price');
            },
            'genres',
        ]);

        $relatedEvents = Event::with([
            'city',
            'venue',
            'images',
            'ticketTypes' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('price');
            },
            'genres',
        ])
            ->where('status', 'published')
            ->where('id', '!=', $event->id)
            ->where('start_at', '>=', now())
            ->where('city_id', $event->city_id)
            ->orderBy('start_at')
            ->take(6)
            ->get();

        return view('frontend.events.show', compact(
            'event',
            'relatedEvents'
        ));
    }
}
