<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\City;
use App\Models\Event;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{


    public function index()
    {
        $eventRelations = [
            'city',
            'venue',
            'ticketTypes' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('price');
            },
            'genres',
        ];

        $baseQuery = Event::with($eventRelations)
            ->where('status', 'published')
            ->whereHas('city', fn($query) => $query->where('is_active', true))
            ->whereHas('venue', fn($query) => $query->where('is_active', true))
            ->where('start_at', '>=', now());

        // الفعاليات المميزة
        $featuredEvents = (clone $baseQuery)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('start_at')
            ->take(8)
            ->get();

        // الفعاليات العادية
        $regularEvents = (clone $baseQuery)
            ->where('is_featured', false)
            ->orderBy('sort_order')
            ->orderBy('start_at')
            ->take(8)
            ->get();

        $cities = City::where('is_active', true)
            ->withCount([
                'events' => fn($query) => $query
                    ->where('status', 'published')
                    ->where('start_at', '>=', now()),
            ])
            ->orderBy('sort_order')
            ->orderBy('name_ar')
            ->get();

        $genres = Genre::where('is_active', true)
            ->withCount('events')
            ->orderBy('sort_order')
            ->get();

        $artists = Artist::where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name_ar')
            ->take(12)
            ->get();

        return view('frontend.index', compact(
            'featuredEvents',
            'regularEvents',
            'cities',
            'genres',
            'artists'
        ));
    }
}
