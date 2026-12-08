<?php

namespace App\Support;

use App\Models\Package;
use Illuminate\Support\Collection;

/** The coach packages the owner chose to feature (Coach Tours menu and Coach Tours page). */
class CoachTrips
{
    /** slug => [label, which gallery photo to show]. Southern Loop's cover looks the same as Full Loop's, so it uses its second photo. */
    private const TRIPS = [
        'classic-scotland-loop' => ['Classic Scotland Loop', 0],
        'full-loop-ireland' => ['Full Loop Ireland', 0],
        'southern-loop-ireland' => ['Southern Loop Ireland', 1],
        'the-emerald-highland-experience' => ['The Emerald & Highland Experience', 0],
    ];

    /** One entry per trip, in order. Photo and nights are null until the package exists and is published. */
    public static function all(): Collection
    {
        $packages = Package::with('images')->where('is_published', true)->whereIn('slug', array_keys(self::TRIPS))->get()->keyBy('slug');

        return collect(self::TRIPS)->map(function (array $trip, string $slug) use ($packages) {
            $package = $packages->get($slug);
            $photos = $package?->images->sortBy('sort')->values();

            return (object) [
                'url' => route('packages.show', $slug),
                'title' => $trip[0],
                'nights' => $package?->nights,
                'photo' => ($photos?->get($trip[1]) ?? $photos?->first())?->path,
            ];
        })->values();
    }
}
