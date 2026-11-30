<?php

namespace Webkul\Installer\Http\Controllers;

use Illuminate\Http\Response as IlluminateResponse;

class ImageCacheController
{
    /**
     * Cache template
     *
     * @var string
     */
    protected $template;

    /**
     * Get HTTP response of the product logo.
     *
     * Older layouts preloaded this route. It serves the local Lyris mark
     * instead of fetching a logo from the upstream project.
     *
     * @param  string  $filename
     * @return Illuminate\Http\Response
     */
    public function getImage($filename)
    {
        $path = public_path((string) config('branding.assets.logo'));

        $content = is_file($path) ? (string) file_get_contents($path) : '';

        return $this->buildResponse($content);
    }

    /**
     * Builds HTTP response from given image data
     *
     * @param  string  $content
     * @return Illuminate\Http\Response
     */
    protected function buildResponse($content)
    {
        /**
         * Define mime type
         */
        $mime = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $content);

        /**
         * Respond with 304 not modified if browser has the image cached
         */
        $eTag = md5($content);

        $notModified = isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] == $eTag;

        $content = $notModified ? null : $content;

        $statusCode = $notModified ? 304 : 200;

        /**
         * Return http response
         */
        return new IlluminateResponse($content, $statusCode, [
            'Content-Type' => $mime,
            'Cache-Control' => 'max-age=10080, public',
            'Content-Length' => strlen($content),
            'Etag' => $eTag,
        ]);
    }
}
