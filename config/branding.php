<?php

/*
|--------------------------------------------------------------------------
| Lyris CRM branding
|--------------------------------------------------------------------------
|
| User-facing product name, company and logo paths. Views, mail defaults and
| the installer read this file so a later upstream merge only has to keep
| these values (and public/branding) instead of hunting through templates.
|
| PHP namespaces, the Webkul package names and the database stay as they are.
|
*/

return [
    'name' => 'Lyris CRM',

    'short_name' => 'Lyris',

    'company' => 'LYRIS SAS',

    'url' => 'https://lyrisgroup.com',

    'mail_from_name' => 'Lyris CRM',

    'mail_from_address' => 'crm@lyrisgroup.com',

    'mail_domain' => 'lyrisgroup.com',

    /*
    | Paths are relative to public/. Served with asset() so a shared-host
    | deploy does not need a Vite rebuild. The same artwork is also written
    | over the published admin/installer build so old cached markup still
    | shows Lyris until the new views are live.
    */
    'assets' => [
        'logo' => 'branding/logo.png',
        'logo_dark' => 'branding/logo-dark.png',
        'icon' => 'branding/icon.png',
        'icon_dark' => 'branding/icon-dark.png',
        'favicon' => 'branding/favicon.ico',
    ],
];
