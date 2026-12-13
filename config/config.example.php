<?php
/**
 * B M Mulay & Co. — application configuration template.
 *
 * Copy this file to config/config.php and edit the values for your server.
 * config/config.php is git-ignored so real credentials never land in the repo.
 */

return [
    // ------------------------------------------------------------------
    // MySQL database
    // ------------------------------------------------------------------
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'bmmulay',
        'user'     => 'bmmulay_user',
        'pass'     => 'change-me',
        'charset'  => 'utf8mb4',
        'socket'   => null,          // e.g. '/run/mysqld/mysqld.sock' if you prefer
    ],

    // ------------------------------------------------------------------
    // Site
    // ------------------------------------------------------------------
    'app' => [
        // Canonical URL of the site, without a trailing slash.
        // Links are built from the current request (so a subfolder install or a
        // different port keeps working); this value is the fallback used by
        // CLI scripts such as the installer.
        'url'          => 'http://localhost:8080',
        // Optional. Leave empty to auto-detect from where index.php is served —
        // '/LIVEpro/bmmulay' under XAMPP, '' at the document root. Set it only
        // when a proxy hides the real path.
        'base_path'    => '',
        'name'         => 'B M Mulay & Co.',
        'tagline'      => 'Chartered Accountants · Nagpur',
        'env'          => 'production',   // production | development
        'timezone'     => 'Asia/Kolkata',
        'debug'        => false,
        'locale'       => 'en_IN',
        // Salt for signed URLs / remember-me tokens. Change once at install.
        'key'          => 'change-this-to-a-long-random-string',
        'session_name' => 'bmm_session',
        // Uploads
        'upload_max_bytes' => 4 * 1024 * 1024,
        'uploads_path'     => 'uploads',
        'uploads_url'      => 'uploads',
    ],

    // ------------------------------------------------------------------
    // First administrator (used by database/install.php)
    // ------------------------------------------------------------------
    'admin' => [
        'name'     => 'B M Mulay',
        'email'    => 'admin@bmmulay.com',
        'password' => 'Admin@12345',
    ],

    // ------------------------------------------------------------------
    // Demo content (blog posts, services, pages). Set false for a clean install.
    // ------------------------------------------------------------------
    'seed_demo_content' => true,

    // ------------------------------------------------------------------
    // Mail — PHP mail() by default. Add SMTP credentials to use SMTP.
    // ------------------------------------------------------------------
    'mail' => [
        'transport'   => 'mail',        // mail | smtp
        'from'        => 'no-reply@bmmulay.com',
        'from_name'   => 'B M Mulay & Co.',
        'notify_to'   => 'contact@bmmulay.com',
        'smtp' => [
            'host'       => 'smtp.example.com',
            'port'       => 587,
            'user'       => '',
            'pass'       => '',
            'encryption' => 'tls',      // tls | ssl | none
        ],
    ],

    // ------------------------------------------------------------------
    // Business details shown across the site (editable in the CMS too)
    // ------------------------------------------------------------------
    'business' => [
        'phone'        => '+91 98220 11223',
        'phone_alt'    => '+91 712 244 5566',
        'whatsapp'     => '919822011223',
        'email'        => 'contact@bmmulay.com',
        'address_line' => '2nd Floor, Shreeji Chambers, Kingsway Road',
        'city'         => 'Nagpur',
        'state'        => 'Maharashtra',
        'pincode'      => '440001',
        'hours'        => 'Mon – Sat · 10:00 am – 7:00 pm',
        'map_query'    => 'Kingsway Road, Nagpur, Maharashtra 440001',
    ],
];
