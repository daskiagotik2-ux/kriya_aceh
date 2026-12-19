<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->where('id', 1)->update([
            'background_music_path' => 'audio/ratoh-background.mp3',
        ]);
    }

    public function down(): void
    {
        DB::table('site_settings')->where('id', 1)->update([
            'background_music_path' => 'audio/site-background.mp3',
        ]);
    }
};
