<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Mail\MailService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function index()
    {

        return Inertia::render('Auth/Login');
    }

    public function login(Request $request, MailService $svc)
    {

        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $svc->attemptLogin($data['email'], $data['password'])) {

            return redirect()->back()
                ->withErrors(['errors' => 'Login failed. Please check your email/password or server settings.']);
        }

        return redirect()->route('mail.index')->with('success', 'You are logged in successfully!');
    }

    public function logout(MailService $svc)
    {
        $svc->logout();
        return redirect()->route('mail.login');
    }
}
