<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Facebook page link for the footer button (owner, 2026-12-08). Only fills an empty setting, so a link
 * entered in Admin > Site settings is kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('settings')->where('key', 'facebook_url')->value('value')) {
            DB::table('settings')->updateOrInsert(['key' => 'facebook_url'], ['value' => 'https://www.facebook.com/goscottishtours/']);
        }
        Setting::flush();
    }

    public function down(): void
    {
    }
};
