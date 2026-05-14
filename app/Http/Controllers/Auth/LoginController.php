<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\ResponseResource;
use App\Services\Auth\Interfaces\AuthServiceInterface;
use App\Services\DTO\ResponseDTO;
use App\Services\Enums\ResponseStatusCodesEnum;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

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
    protected $redirectTo = '/home';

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


    public function login(
        LoginRequest $request,
        AuthServiceInterface $authService
    ): ResponseResource
    {
        $tokenData = $authService->login($request->getData());
        return new ResponseResource(
            new ResponseDTO(
                !empty($tokenData),
                ResponseStatusCodesEnum::OK->value,
                $tokenData,
            )
        );
    }

    public function logout(
        Request $request,
        AuthServiceInterface $authService
    ): ResponseResource
    {
        $authService->logout();

        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                ['message' => 'Logged out'],
            )
        );
    }

}
