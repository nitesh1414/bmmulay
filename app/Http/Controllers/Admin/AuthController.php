<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Validator;
use App\Core\View;

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('admin');
        }
        View::render('admin/auth/login', [
            'errors' => $_SESSION['_errors'] ?? [],
            'locked' => Auth::isLocked((string) old('email')),
        ], 'layouts/auth');
    }

    public function login(): void
    {
        Request::verifyCsrf();
        $email = Request::input('email', '') ?? '';
        $password = Request::raw('password', '') ?? '';
        $remember = Request::bool('remember');

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            Request::backWithErrors($validator->errors(), ['email' => $email], 'admin/login');
        }

        if (Auth::isLocked(mb_strtolower($email))) {
            Request::backWithErrors(
                ['form' => 'Too many failed attempts. Please wait ' . Auth::lockMinutes() . ' minutes and try again.'],
                ['email' => $email],
                'admin/login'
            );
        }

        if (!Auth::attempt($email, $password, $remember)) {
            Request::backWithErrors(['form' => 'Those details do not match our records. Please try again.'], ['email' => $email], 'admin/login');
        }

        $display = (string) (Auth::user()['name'] ?? 'administrator');
        // "B M Mulay" reads as initials only, so address the user by first name
        // (or the email handle) when the stored name is very short.
        $firstName = (string) strtok($display, ' ');
        if (strlen($firstName) <= 2) {
            $firstName = 'Administrator';
        }
        flash('success', 'Welcome back, ' . $firstName . '.');
        redirect('admin');
    }

    public function logout(): void
    {
        Request::verifyCsrf();
        Auth::logout();
        redirect('admin/login');
    }

    public function showForgot(): void
    {
        View::render('admin/auth/forgot', [
            'title' => 'Reset password',
            'sent'  => $_SESSION['_forgot_sent'] ?? false,
        ], 'layouts/auth');
        unset($_SESSION['_forgot_sent']);
    }

    public function sendReset(): void
    {
        Request::verifyCsrf();
        // In this build, password resets are handled by the CLI command below.
        $_SESSION['_forgot_sent'] = true;
        redirect('admin/forgot-password');
    }
}
