<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * /wales-chauffeur-driven laid out like the source page (owner, 2026-12-08): no sidebar or testimonials, no visible
 * page heading, and the source's own Wales "Contact Us Today" text.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'src-wales-chauffeur-driven')->first();
        if (! $page) {
            return;
        }
        $data = json_decode($page->data ?? '[]', true) ?: [];
        $data['layout'] = 'chauffeur';
        $data['h1'] = 'Chauffeur Driven Tours of Wales';
        $data['contact'] = [
            'Are you finally ready to bite the bullet and treat yourself to the vacation you sooo deserve? Then it’s time to get in touch with us at GoScottishTours! Our team is here to answer any questions you might have about travelling through the breathtaking landscapes of Wales.',
            'We’ll help you build your perfect Welsh getaway from the ground up. You’ll be assigned a dedicated travel expert who knows our Wales tours inside and out—someone who’ll guide you from planning to the final farewell, making sure everything runs smoothly.',
            'Click here to contact us, ask a question, or schedule a call to chat about our chauffeur-driven Wales tour packages. We’re here to walk you through every option and help you plan with confidence. We can’t wait to hear from you!',
        ];
        DB::table('pages')->where('id', $page->id)->update(['data' => json_encode($data)]);
    }

    public function down(): void
    {
    }
};
