<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\Seo;

class BlogController extends Controller
{
    /**
     * The seven stories on /blogs, as on goscottishtours.com/blogs: [post slug, title, photo, text].
     * Order: the large one, four beside it, two feature columns.
     */
    private const FEATURED = [
        ['family-trip-to-ireland-5-fun-days-1', 'Your Family Trip To Ireland: 5 Fun Days Out', 'family-trip', 'When it comes to family days out in Ireland, we certainly are spoilt for choice. We have a vast range of zoos, parks and family-oriented attractions for visitors to pick and choose from, ensuring that you and your brood are never bored…'],
        ['nine-best-castle-tours-in-ireland', 'The Nine Best Castle Tours In Ireland', 'castle-tours', null],
        ['touring-ireland-six-national-parks-3', 'Touring Ireland: Our Six National Parks', 'national-parks', null],
        ['historical-places-in-ireland-3', 'The Top 5 Historical Places in Ireland', 'historical-places', null],
        ['family-trip-to-ireland-5-fun-days-1', 'Your Family Trip To Ireland: 5 Fun Days Out', 'days-out', null],
        ['food-drink', 'Food & Drink', 'food-drink', '1. Galway City Seafood Selection Ireland’s cultural heart is Galway City. Offering a cornucopia of fresh, delicious seafood, the city has endless places to sample native mussels, crab, snapper and more. Make sure to snack on some of Galway’s locally-sourced, fresh seafood during our Irish Gold tour if you want a real taste of Ireland. …'],
        ['haunted-hotspots', 'Haunted Hotspots', 'haunted-hotspots', '1. Charleville Castle A Gothic castle hiding in the oak forests of Co. Offaly, Charleville is a favourite spot for ghost hunters and history fanatics everywhere. Tour the eerie halls and learn all the secrets of the fortification, which has a surprisingly spooky past. A chauffeur driven tour to Charleville is a must. 2. …'],
    ];

    public function index()
    {
        // a story whose post is unpublished or deleted drops out
        $published = Post::published()->whereIn('slug', array_column(self::FEATURED, 0))->pluck('slug')->flip();
        $stories = collect(self::FEATURED)->map(fn ($s) => $published->has($s[0]) ? [
            'url' => route('blog.show', $s[0]), 'title' => $s[1], 'image' => asset("images/site/blog-{$s[2]}.webp"), 'text' => $s[3],
        ] : null);

        return view('blog.index', [
            'lead' => $stories[0],
            'side' => $stories->slice(1, 4)->filter(),
            'columns' => $stories->slice(5)->filter()->values()->all(),
            'seo' => Seo::make('Scotland Travel Blog', 'Travel guides, itineraries and ideas for planning a Scotland vacation: castles, glens, whisky and island escapes.', [
                'canonical' => route('blog.index'),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Blog', 'url' => route('blog.index')]],
            ]),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        return view('blog.show', [
            'post' => $post,
            'seo' => Seo::make($post->seo_title ?: $post->title, $post->meta_description ?: $post->excerpt, [
                'image' => $post->image, 'noindex' => $post->noindex, 'type' => 'article',
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Blog', 'url' => route('blog.index')], ['name' => $post->title, 'url' => route('blog.show', $post->slug)]],
                'schema' => [['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->title, 'datePublished' => $post->published_at?->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String()]],
            ]),
        ]);
    }
}
