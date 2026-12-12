<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Upload;
use App\Core\View;
use App\Models\Media;

final class MediaController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        View::render('admin/media/index', [
            'title'  => 'Media library',
            'result' => Media::paginate(max(1, (int) ($_GET['page'] ?? 1)), $search),
            'search' => $search,
        ], 'layouts/admin');
    }

    public function upload(): void
    {
        Request::verifyCsrf();
        $files = Request::file('files');
        $uploaded = 0;
        $errors = [];

        if (is_array($files['name'] ?? null)) {
            // Multiple upload
            foreach ($files['name'] as $index => $name) {
                $single = [
                    'name'     => $files['name'][$index],
                    'type'     => $files['type'][$index],
                    'tmp_name' => $files['tmp_name'][$index],
                    'error'    => $files['error'][$index],
                    'size'     => $files['size'][$index],
                ];
                if (($single['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $result = Upload::image($single, 'media');
                if ($result['ok']) {
                    Media::record($single, $result['path'], Auth::id());
                    $uploaded++;
                } else {
                    $errors[] = $name . ': ' . $result['error'];
                }
            }
        } elseif ($files && ($files['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $result = Upload::image($files, 'media');
            if ($result['ok']) {
                Media::record($files, $result['path'], Auth::id());
                $uploaded++;
            } else {
                $errors[] = $result['error'];
            }
        }

        if ($uploaded > 0) {
            flash('success', $uploaded . ' image' . ($uploaded === 1 ? '' : 's') . ' uploaded.');
        }
        foreach ($errors as $error) {
            flash('error', $error);
        }
        redirect('admin/media');
    }

    public function destroy(string $id): void
    {
        Request::verifyCsrf();
        Media::delete((int) $id);
        flash('success', 'Media item deleted.');
        redirect('admin/media');
    }

    /** JSON listing used by the cover-image picker. */
    public function api(): void
    {
        header('Content-Type: application/json');
        $items = Media::paginate(1, trim((string) ($_GET['q'] ?? '')))['items'];
        echo json_encode(array_map(static fn (array $m): array => [
            'id'   => (int) $m['id'],
            'path' => $m['path'],
            'url'  => upload_url($m['path']),
            'name' => $m['filename'],
        ], $items));
    }
}
