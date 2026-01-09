<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(\Illuminate\Http\Request $request)
    {
        $this->validateLogin($request);

        // API Login
        $apiService = app(\App\Services\ProductApiService::class);
        $apiData = $apiService->login($request->email, $request->password);

        // Check if API call was successful and returned data
        if ($apiData) {
            // Flexible data extraction
            $userData = isset($apiData['user']) ? $apiData['user'] : (isset($apiData['data']['user']) ? $apiData['data']['user'] : $apiData);

            if (isset($userData['id'])) {
                // Sync to local DB to allow Auth::login to work
                $user = \App\Models\User::updateOrCreate(
                    ['id' => $userData['id']],
                    [
                        'name' => $userData['name'],
                        'email' => $userData['email'],
                        'password' => bcrypt($request->password), // Sync password just in case
                        'role' => $userData['role'] ?? 'user',
                    ]
                );

                \Illuminate\Support\Facades\Auth::login($user);

                return $this->sendLoginResponse($request);
            }
        }

        // If we got here, login failed
        return $this->sendFailedLoginResponse($request);
    }
}
