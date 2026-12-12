<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Auth;
use App\Core\Cache;
use App\Core\DB;
use App\Core\Request;
use App\Core\Upload;
use App\Core\View;
use App\Models\Content;
use App\Models\Media;

/**
 * Team members, testimonials, FAQs, announcements and home page blocks.
 */
final class ContentController
{
    // ------------------------------------------------------------------ team
    public function team(): void
    {
        View::render('admin/content/team', [
            'title' => 'Team members',
            'team'  => Content::team(false),
        ], 'layouts/admin');
    }

    public function saveTeam(): void
    {
        Request::verifyCsrf();
        $id = Request::int('id');
        $data = [
            'name'           => Request::input('name', '') ?? '',
            'designation'    => Request::input('designation', '') ?? '',
            'qualifications' => Request::input('qualifications', '') ?? '',
            'bio'            => Request::raw('bio', '') ?? '',
            'email'          => Request::input('email', '') ?? '',
            'linkedin'       => Request::input('linkedin', '') ?? '',
            'sort_order'     => Request::int('sort_order'),
            'is_active'      => Request::bool('is_active') ? 1 : 0,
            'photo'          => Request::input('photo', '') ?? '',
        ];
        if ($data['name'] === '') {
            flash('error', 'A name is required.');
            redirect('admin/team');
        }
        $file = Request::file('photo_file');
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $result = Upload::image($file, 'team');
            if ($result['ok']) {
                Media::record($file, $result['path'], Auth::id());
                $data['photo'] = $result['path'];
            }
        }
        if ($data['photo'] === '') {
            $data['photo'] = null;
        }

        if ($id) {
            DB::update('team_members', $data, 'id = :id', ['id' => $id]);
            flash('success', 'Team member updated.');
        } else {
            DB::insert('team_members', $data + ['created_at' => date('Y-m-d H:i:s')]);
            flash('success', 'Team member added.');
        }
        Cache::forget('sw_version');
        redirect('admin/team');
    }

    public function deleteTeam(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('team_members', 'id = ?', [(int) $id]);
        flash('success', 'Team member removed.');
        redirect('admin/team');
    }

    // ---------------------------------------------------------- testimonials
    public function testimonials(): void
    {
        View::render('admin/content/testimonials', [
            'title'        => 'Testimonials',
            'testimonials' => Content::testimonials(false),
        ], 'layouts/admin');
    }

    public function saveTestimonial(): void
    {
        Request::verifyCsrf();
        $id = Request::int('id');
        $data = [
            'name'       => Request::input('name', '') ?? '',
            'role'       => Request::input('role', '') ?? '',
            'quote'      => Request::raw('quote', '') ?? '',
            'rating'     => max(1, min(5, Request::int('rating', 5))),
            'sort_order' => Request::int('sort_order'),
            'is_active'  => Request::bool('is_active') ? 1 : 0,
        ];
        if ($data['name'] === '' || $data['quote'] === '') {
            flash('error', 'Name and quote are required.');
            redirect('admin/testimonials');
        }
        if ($id) {
            DB::update('testimonials', $data, 'id = :id', ['id' => $id]);
        } else {
            DB::insert('testimonials', $data + ['created_at' => date('Y-m-d H:i:s')]);
        }
        Cache::forget('sw_version');
        flash('success', 'Testimonial saved.');
        redirect('admin/testimonials');
    }

    public function deleteTestimonial(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('testimonials', 'id = ?', [(int) $id]);
        flash('success', 'Testimonial removed.');
        redirect('admin/testimonials');
    }

    // ------------------------------------------------------------------ faqs
    public function faqs(): void
    {
        View::render('admin/content/faqs', [
            'title' => 'FAQs',
            'faqs'  => Content::faqs(null, false),
            'categories' => ['general' => 'General', 'income-tax' => 'Income tax', 'gst' => 'GST', 'appeals' => 'Appeals', 'audit' => 'Audit'],
        ], 'layouts/admin');
    }

    public function saveFaq(): void
    {
        Request::verifyCsrf();
        $id = Request::int('id');
        $data = [
            'question'   => Request::input('question', '') ?? '',
            'answer'     => Request::raw('answer', '') ?? '',
            'category'   => Request::input('category', 'general') ?? 'general',
            'sort_order' => Request::int('sort_order'),
            'is_active'  => Request::bool('is_active') ? 1 : 0,
        ];
        if ($data['question'] === '' || $data['answer'] === '') {
            flash('error', 'Question and answer are required.');
            redirect('admin/faqs');
        }
        if ($id) {
            DB::update('faqs', $data, 'id = :id', ['id' => $id]);
        } else {
            DB::insert('faqs', $data);
        }
        flash('success', 'FAQ saved.');
        redirect('admin/faqs');
    }

    public function deleteFaq(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('faqs', 'id = ?', [(int) $id]);
        flash('success', 'FAQ removed.');
        redirect('admin/faqs');
    }

    // --------------------------------------------------------- announcements
    public function announcements(): void
    {
        View::render('admin/content/announcements', [
            'title'         => 'Announcements',
            'announcements' => Content::announcements(false),
        ], 'layouts/admin');
    }

    public function saveAnnouncement(): void
    {
        Request::verifyCsrf();
        $id = Request::int('id');
        $data = [
            'title'      => Request::input('title', '') ?? '',
            'body'       => Request::raw('body', '') ?? '',
            'link_url'   => Request::input('link_url', '') ?? '',
            'sort_order' => Request::int('sort_order'),
            'is_active'  => Request::bool('is_active') ? 1 : 0,
        ];
        if ($data['title'] === '') {
            flash('error', 'A title is required.');
            redirect('admin/announcements');
        }
        if ($id) {
            DB::update('announcements', $data, 'id = :id', ['id' => $id]);
        } else {
            DB::insert('announcements', $data + ['created_at' => date('Y-m-d H:i:s')]);
        }
        flash('success', 'Announcement saved.');
        redirect('admin/announcements');
    }

    public function deleteAnnouncement(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('announcements', 'id = ?', [(int) $id]);
        flash('success', 'Announcement removed.');
        redirect('admin/announcements');
    }

    // ------------------------------------------------------------ home blocks
    public function home(): void
    {
        View::render('admin/content/home', [
            'title'  => 'Home page sections',
            'blocks' => Content::homeBlocks(),
        ], 'layouts/admin');
    }

    public function saveHome(): void
    {
        Request::verifyCsrf();
        $id = Request::int('id');
        $data = [
            'label'      => Request::input('label', '') ?? '',
            'title'      => Request::input('title', '') ?? '',
            'subtitle'   => Request::input('subtitle', '') ?? '',
            'body'       => Request::raw('body', '') ?? '',
            'cta_label'  => Request::input('cta_label', '') ?? '',
            'cta_url'    => Request::input('cta_url', '') ?? '',
            'sort_order' => Request::int('sort_order'),
            'is_active'  => Request::bool('is_active') ? 1 : 0,
        ];
        $file = Request::file('image_file');
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $result = Upload::image($file, 'section');
            if ($result['ok']) {
                Media::record($file, $result['path'], Auth::id());
                $data['image'] = $result['path'];
            }
        }
        if ($id) {
            DB::update('home_blocks', $data, 'id = :id', ['id' => $id]);
            flash('success', 'Section updated.');
        }
        Cache::forget('sw_version');
        redirect('admin/home-sections');
    }
}
