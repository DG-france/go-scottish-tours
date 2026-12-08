<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * /wales laid out like goscottishtours.com/wales (owner, 2026-12-08): "Trip to Wales" hero, no sidebar or testimonials,
 * the source's own Contact Us Today text, and the hero leftovers (headline + two Google badge images) taken out of the body.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'src-wales')->first();
        if (! $page) {
            return;
        }
        $data = json_decode($page->data ?? '[]', true) ?: [];
        $data['layout'] = 'country';
        $data['hero'] = ['Find the best value vacation', 'Trip to Wales'];
        $data['contact'] = [
            'Are you finally ready to bite the bullet and treat yourself to the vacation you sooo deserve? Then it’s time to get in touch with us! Contact us at GoScottishTours where we will answer any questions or queries you may have.',
            'We’ll help you to build your Scottish dream vacation from scratch and you’ll be assigned a travel guide who has a vast and in-depth knowledge of our Scotland trips. This guide will be with you from beginning to end, ready to help you with any problems.',
            'Click here to contact us, ask us a question or schedule a phone call to talk about our Scotland package deals. We will provide you with information on any and all of our Scotland trip packages, helping you get to grips with planning and deciding. We can’t wait to hear from you!',
        ];
        $content = (string) $page->content;
        $start = strpos($content, '<h2>Self-Drive Wales');
        // only cut when what is in front is the copied hero, so text added in the admin is kept
        if ($start && str_contains(substr($content, 0, $start), 'Find the best value vacation')) {
            $content = substr($content, $start);
        }
        DB::table('pages')->where('id', $page->id)->update(['data' => json_encode($data), 'content' => $content]);
    }

    public function down(): void
    {
    }
};
