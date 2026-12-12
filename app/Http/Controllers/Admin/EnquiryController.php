<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\DB;
use App\Core\Request;
use App\Core\View;
use App\Models\Enquiry;

final class EnquiryController
{
    public function index(): void
    {
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? (string) $_GET['status'] : null;
        View::render('admin/enquiries/index', [
            'title'    => 'Enquiries',
            'result'   => Enquiry::paginate($status, max(1, (int) ($_GET['page'] ?? 1))),
            'status'   => $status,
            'statuses' => Enquiry::STATUSES,
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        $enquiry = Enquiry::find((int) $id);
        if (!$enquiry) {
            flash('error', 'Enquiry not found.');
            redirect('admin/enquiries');
        }
        if ($enquiry['status'] === 'new') {
            DB::update('enquiries', ['status' => 'in_progress'], 'id = :id', ['id' => $enquiry['id']]);
            $enquiry['status'] = 'in_progress';
        }
        View::render('admin/enquiries/show', [
            'title'   => 'Enquiry from ' . $enquiry['name'],
            'enquiry' => $enquiry,
            'statuses'=> Enquiry::STATUSES,
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Request::verifyCsrf();
        $status = Request::input('status', 'new') ?? 'new';
        if (!isset(Enquiry::STATUSES[$status])) {
            $status = 'new';
        }
        DB::update('enquiries', [
            'status'     => $status,
            'admin_note' => Request::raw('admin_note', '') ?? '',
        ], 'id = :id', ['id' => (int) $id]);
        flash('success', 'Enquiry updated.');
        redirect('admin/enquiries/' . (int) $id);
    }

    public function destroy(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('enquiries', 'id = ?', [(int) $id]);
        flash('success', 'Enquiry deleted.');
        redirect('admin/enquiries');
    }
}
