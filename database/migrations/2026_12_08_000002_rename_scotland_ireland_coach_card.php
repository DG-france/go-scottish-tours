<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Coach Tours landing (page key tour-coach-tours): new title and description on the Scotland and Ireland card
 * (owner, 2026-12-08). The data file (landings/coach-tours.php) carries the same text.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'tour-coach-tours')->first();
        if (! $page) {
            return;
        }
        $data = json_decode($page->data ?? '[]', true) ?: [];
        foreach ($data['sections'] ?? [] as $i => $section) {
            if (($section['type'] ?? null) !== 'cards') {
                continue;
            }
            foreach ($section['items'] ?? [] as $n => $card) {
                if (($card['url'] ?? null) === '/scotland-and-ireland-tours') {
                    $data['sections'][$i]['items'][$n]['title'] = 'Scotland and Ireland Coach Tours';
                    $data['sections'][$i]['items'][$n]['text'] = 'Journey through Scotland and Ireland on a guided coach tour, taking in dramatic landscapes, vibrant cities and rich cultural traditions, with the driving and planning taken care of.';
                }
            }
        }
        DB::table('pages')->where('id', $page->id)->update(['data' => json_encode($data)]);
    }

    public function down(): void
    {
    }
};
