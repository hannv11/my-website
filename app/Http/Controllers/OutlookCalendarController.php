<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class OutlookCalendarController extends Controller
{
    public function redirectToMicrosoft() {
        $query = http_build_query([
            'client_id' => env('OUTLOOK_CLIENT_ID'),
            'response_type' => 'code',
            'redirect_uri' => env('OUTLOOK_REDIRECT_URI'),
            'response_mode' => 'query',
            'scope' => 'offline_access user.read calendars.read',
            'state' => csrf_token(),
        ]);
        return redirect('https://login.microsoftonline.com/common/oauth2/v2.0/authorize?' . $query);
    }

    public function handleMicrosoftCallback(Request $request) {
        $http = new Client();
        $response = $http->post('https://login.microsoftonline.com/common/oauth2/v2.0/token', [
            'form_params' => [
                'client_id' => env('OUTLOOK_CLIENT_ID'),
                'client_secret' => env('OUTLOOK_CLIENT_SECRET'),
                'code' => $request->code,
                'redirect_uri' => env('OUTLOOK_REDIRECT_URI'),
                'grant_type' => 'authorization_code',
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);
        session(['outlook_token' => $data['access_token']]);
        return redirect('/outlook-calendar/events');
    }

    public function listEvents() {
        $token = session('outlook_token');
        if (!$token) return redirect('/outlook-calendar/auth');
        $http = new Client();
        $response = $http->get('https://graph.microsoft.com/v1.0/me/events', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ],
        ]);
        $events = json_decode((string) $response->getBody(), true);
        return view('calendar.events', ['events' => $events['value']]);
    }
} 