<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Cache;
use App\Core\DB;
use App\Core\Request;
use App\Core\Settings;
use App\Core\Upload;
use App\Core\View;
use App\Models\Media;

final class SettingsController
{
    /** Whitelisted settings keys, grouped for the form. */
    public const GROUPS = [
        'Site identity' => [
            'site_name' => 'Site name',
            'tagline'   => 'Tagline',
            'about_short' => 'Short description (footer & meta)',
            'footer_note' => 'Footer note',
            'registration_no' => 'Firm registration no.',
        ],
        'Contact details' => [
            'phone'     => 'Primary phone',
            'phone_alt' => 'Alternate phone',
            'whatsapp'  => 'WhatsApp number (with country code, digits only)',
            'email'     => 'Email address',
            'address_line' => 'Street address',
            'city'      => 'City',
            'state'     => 'State',
            'pincode'   => 'PIN code',
            'hours'     => 'Office hours',
            'map_query' => 'Google Maps search query',
        ],
        'Social links' => [
            'linkedin'  => 'LinkedIn URL',
            'facebook'  => 'Facebook URL',
            'instagram' => 'Instagram URL',
        ],
        'Home page copy' => [
            'hero_kicker'   => 'Hero kicker',
            'hero_title'    => 'Hero heading',
            'hero_subtitle' => 'Hero paragraph',
            'announcement_bar' => 'Announcement bar text',
        ],
        'Statistics' => [
            'stat_1_value' => 'Stat 1 value', 'stat_1_label' => 'Stat 1 label',
            'stat_2_value' => 'Stat 2 value', 'stat_2_label' => 'Stat 2 label',
            'stat_3_value' => 'Stat 3 value', 'stat_3_label' => 'Stat 3 label',
            'stat_4_value' => 'Stat 4 value', 'stat_4_label' => 'Stat 4 label',
        ],
    ];

    public function index(): void
    {
        $values = [];
        foreach (array_merge(...array_values(self::GROUPS)) as $key => $label) {
            $values[$key] = (string) (\App\Core\Settings::get($key, '') ?? '');
        }
        View::render('admin/settings', [
            'title'  => 'Site settings',
            'groups' => self::GROUPS,
            'values' => $values,
            'errors' => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors']);
    }

    public function update(): void
    {
        Request::verifyCsrf();
        $allowed = array_keys(array_merge(...array_values(self::GROUPS)));
        $values = [];
        foreach ($allowed as $key) {
            $values[$key] = trim((string) (Request::raw($key, '') ?? ''));
        }

        if ($values['site_name'] === '' || $values['email'] === '') {
            Request::backWithErrors(['form' => 'Site name and email are required.'], $values, 'admin/settings');
        }

        // Optional hero image replacement
        $file = Request::file('hero_image_file');
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $result = Upload::image($file, 'hero');
            if ($result['ok']) {
                Media::record($file, $result['path'], \App\Core\Auth::id());
                $values['hero_image'] = $result['path'];
            }
        }

        Settings::setMany($values);
        Cache::forget('sw_version');
        flash('success', 'Settings saved.');
        redirect('admin/settings');
    }

    public function account(): void
    {
        View::render('admin/account', [
            'title'  => 'My account',
            'user'   => \App\Core\Auth::user(),
            'errors' => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors']);
    }

    public function updateAccount(): void
    {
        Request::verifyCsrf();
        $user = \App\Core\Auth::user();
        $name = Request::input('name', '') ?? '';
        $email = Request::input('email', '') ?? '';
        $current = Request::raw('current_password', '') ?? '';
        $new = Request::raw('new_password', '') ?? '';
        $confirm = Request::raw('confirm_password', '') ?? '';

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Name is required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if (DB::value('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $user['id']])) {
            $errors['email'] = 'That email is already in use.';
        }
        if ($new !== '' || $confirm !== '' || $current !== '') {
            if (!password_verify($current, (string) $user['password_hash'])) {
                $errors['current_password'] = 'Your current password is incorrect.';
            }
            if (strlen($new) < 10) {
                $errors['new_password'] = 'Use at least 10 characters.';
            }
            if ($new !== $confirm) {
                $errors['confirm_password'] = 'The passwords do not match.';
            }
        }

        if ($errors) {
            Request::backWithErrors($errors, ['name' => $name, 'email' => $email], 'admin/account');
        }

        $data = ['name' => $name, 'email' => $email];
        if ($new !== '') {
            $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        }
        DB::update('users', $data, 'id = :id', ['id' => $user['id']]);
        flash('success', 'Account updated.');
        redirect('admin/account');
    }
}
