<?php

if (! function_exists('bouncer')) {
    function bouncer()
    {
        return app()->make('bouncer');
    }
}

if (! function_exists('branding_asset')) {
    /**
     * Public URL for a Lyris logo variant declared in config/branding.php.
     */
    function branding_asset(string $name): string
    {
        return asset(config('branding.assets.'.$name));
    }
}

if (! function_exists('branding_logo_data_uri')) {
    /**
     * Inline a branding image. Quote PDFs cannot rely on a remote asset URL.
     */
    function branding_logo_data_uri(string $name = 'logo'): string
    {
        $relative = config('branding.assets.'.$name);
        $path = public_path($relative);

        if (! is_file($path)) {
            return '';
        }

        $mime = function_exists('mime_content_type') ? mime_content_type($path) : false;

        return 'data:'.($mime ?: 'image/png').';base64,'.base64_encode((string) file_get_contents($path));
    }
}

if (! function_exists('branding_is_vendor_footer')) {
    /**
     * The upstream "powered by" line, including the French copy stored on
     * existing installs. A footer the operator wrote themselves is left alone.
     */
    function branding_is_vendor_footer(?string $html): bool
    {
        if ($html === null || trim($html) === '') {
            return false;
        }

        return (bool) preg_match('/krayin|webkul|krayincrm|propuls/i', $html);
    }
}
