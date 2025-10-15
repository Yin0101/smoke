<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\User;
use Exception;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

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
    protected $redirectTo;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->redirectTo = route('admin.home.detail');
        $this->middleware('guest')->except('logout');
    }

    protected function validateLogin(Request $request): void
    {
        $request->validate([
            $this->username() => ['required', 'string',
                function ($attribute, $value, $fail) use ($request) {
                    $user = User::query()
                        ->where('username', $request->get('username'))
                        ->online()
                        ->first();

                    if (!$user) {
                        $fail('These credentials do not match our records.');
                    }
                }],
            'password' => 'required|string',
        ]);
    }

    public function username(): string
    {
        return 'username';
    }

    protected function loggedOut(Request $request)
    {
        return redirect(route('login'));
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $response = $this->attemptLogin($request);

        if ($response instanceof RedirectResponse) {
            return $response;
        }

        if ($response) {
            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * @throws ValidationException
     * @throws Exception
     */
    protected function attemptLogin(Request $request)
    {
        $credentials = $this->credentials($request);

        if ($this->guard()->validate($credentials)) {
            $user = $this->guard()->getLastAttempted();

            $is2FAEnabled = env('IS_2FA_ENABLED', false);
            if (!$is2FAEnabled) {
                return $this->guard()->attempt($credentials, $request->filled('remember'));
            }

            $otp = random_int(100000, 999999);

            $user->update([
                'otp' => $otp,
                'otp_expiry' => now()->addMinutes(5),
            ]);

            Mail::to($user->email)->send(new OtpMail($otp, $user->name, $user->email));

            session([
                'auth.otp_id' => $user->id,
            ]);

            return redirect()->route('verify-otp-form');
        }

        return $this->sendFailedLoginResponse($request);
    }
}
