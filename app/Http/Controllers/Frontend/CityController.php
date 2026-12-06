<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Event;
use Illuminate\Http\Request;

class CityController extends Controller
{

    public function index(Request $request)
    {
        $cities = City::where('is_active', true)
            ->withCount(['events' => function ($query) {
                $query->where('status', 'published')
                    ->where('start_at', '>=', now());
            }])
            ->orderBy('sort_order')
            ->get();

        $selectedCity = null;

        $eventsQuery = Event::with([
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
            ->where('start_at', '>=', now());

        if ($request->filled('city')) {
            $selectedCity = City::where('slug', $request->city)
                ->where('is_active', true)
                ->firstOrFail();

            $eventsQuery->where('city_id', $selectedCity->id);
        }

        $events = $eventsQuery
            ->orderBy('start_at')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.cities.index', compact(
            'cities',
            'selectedCity',
            'events'
        ));
    }
}
