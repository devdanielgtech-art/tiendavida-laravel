<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Gregwar\Captcha\CaptchaBuilder;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm()
    {
        // Generar CAPTCHA
        $builder = new CaptchaBuilder();
        $builder->build();
        session(['captcha_code' => $builder->getPhrase()]);
        
        return view('auth.login', ['captcha' => $builder]);
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        // Verificar CAPTCHA
        $captcha = $request->input('captcha');
        if ($captcha != session('captcha_code')) {
            return redirect()->back()
                ->withErrors(['captcha' => 'El código CAPTCHA es incorrecto'])
                ->withInput($request->except('captcha'));
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        return $this->sendFailedLoginResponse($request);
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
            'captcha' => 'required|string',
        ]);
    }

    public function refreshCaptcha()
    {
        $builder = new CaptchaBuilder();
        $builder->build();
        session(['captcha_code' => $builder->getPhrase()]);
        
        return response()->json([
            'captcha_image' => $builder->inline(),
            'captcha_code' => session('captcha_code')
        ]);
    }
}