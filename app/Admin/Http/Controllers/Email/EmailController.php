<?php

namespace App\Admin\Http\Controllers\Email;

use App\Admin\Http\Controllers\Controller;
use App\Services\EmailService;
use Google_Client;
use Google\Service\Gmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EmailController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function redirectToGoogle()
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google-credentials.json'));
        $client->addScope(Gmail::GMAIL_READONLY);
        $client->setRedirectUri(route('auth.callback'));
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        return redirect($client->createAuthUrl());
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google-credentials.json'));
        $client->setRedirectUri(route('auth.callback'));

        if ($request->has('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($request->input('code'));
            Session::put('google_access_token', $token);

            return redirect()->route('admin.email.index');
        }

        return redirect()->route('admin.dashboard')->with('error', 'Failed to authenticate with Google.');
    }

    public function index(Request $request)
    {
        // Kiểm tra nếu không có access token thì redirect đến Google auth
        if (!Session::has('google_access_token')) {
            return $this->redirectToGoogle();
        }

        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google-credentials.json'));
        $client->setAccessToken(Session::get('google_access_token'));

        if ($client->isAccessTokenExpired()) {
            // Xử lý khi token hết hạn (refresh token)
            $client->refreshToken($client->getRefreshToken());
            Session::put('google_access_token', $client->getAccessToken());
        }

        $this->emailService->googleClient->setAccessToken(Session::get('google_access_token'));

        $emails = $this->emailService->getInbox($request);

        return view('emails.index', compact('emails'));
    }

    public function show(string $id, Request $request)
    {
        if (!Session::has('google_access_token')) {
            return $this->redirectToGoogle();
        }

        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google-credentials.json'));
        $client->setAccessToken(Session::get('google_access_token'));

        if ($client->isAccessTokenExpired()) {
            $client->refreshToken($client->getRefreshToken());
            Session::put('google_access_token', $client->getAccessToken());
        }

        $this->emailService->googleClient->setAccessToken(Session::get('google_access_token'));

        $email = $this->emailService->getEmailDetail($id);

        // Preserve page param for back navigation
        $page = (int) $request->input('page', 1);

        return view('emails.show', compact('email', 'page'));
    }
}
