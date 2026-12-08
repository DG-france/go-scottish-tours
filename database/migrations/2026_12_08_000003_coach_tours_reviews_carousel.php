<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Coach Tours landing (page key tour-coach-tours): show the Google reviews as a carousel at every screen size
 * (owner, 2026-12-08). The data file (landings/coach-tours.php) has the same flag.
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
            if (($section['type'] ?? null) === 'google_reviews') {
                $data['sections'][$i]['carousel'] = true;
            }
        }
        DB::table('pages')->where('id', $page->id)->update(['data' => json_encode($data)]);
    }

    public function down(): void
    {
    }
};
