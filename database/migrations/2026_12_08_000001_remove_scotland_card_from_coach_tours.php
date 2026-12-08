<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Coach Tours landing (page key tour-coach-tours): remove the "Scotland Tours" coach card (owner, 2026-12-08).
 * The data file (landings/coach-tours.php) no longer has it either.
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
            if (($section['type'] ?? null) === 'cards') {
                $data['sections'][$i]['items'] = array_values(array_filter($section['items'] ?? [], fn ($c) => ($c['url'] ?? null) !== '/scotland-coach-tours'));
            }
        }
        DB::table('pages')->where('id', $page->id)->update(['data' => json_encode($data)]);
    }

    public function down(): void
    {
    }
};
