<?php

use App\Support\Shortcodes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Copied blog posts showed raw page-builder codes ("[vc_row]"). The importer now strips them too. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('posts')->get(['id', 'body', 'excerpt', 'meta_description']) as $post) {
            $changes = [];
            foreach (['body', 'excerpt', 'meta_description'] as $field) {
                $clean = Shortcodes::strip($post->{$field});
                if ($clean !== (string) $post->{$field}) {
                    $changes[$field] = $clean;
                }
            }
            if ($changes) {
                DB::table('posts')->where('id', $post->id)->update($changes);
            }
        }
    }

    public function down(): void
    {
    }
};
