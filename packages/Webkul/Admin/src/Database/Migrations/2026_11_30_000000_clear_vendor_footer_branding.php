<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Drop the upstream footer stored on installs that saved the default
     * "Powered by Krayin / Webkul" line (including the French "Propulsé par"
     * copy). A footer that does not mention that vendor is left in place.
     */
    public function up(): void
    {
        $label = DB::table('core_config')
            ->where('code', 'general.settings.footer.label')
            ->first();

        if (! $label || ! preg_match('/krayin|webkul|krayincrm|propuls/i', (string) $label->value)) {
            return;
        }

        DB::table('core_config')
            ->where('code', 'general.settings.footer.label')
            ->update(['value' => '']);

        DB::table('core_config')
            ->where('code', 'general.settings.footer.show')
            ->update(['value' => '0']);
    }

    /**
     * The vendor sentence is not restored.
     */
    public function down(): void
    {
        //
    }
};
