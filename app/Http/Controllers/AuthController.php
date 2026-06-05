<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\VerifyEmailChangeRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    /**
     * AuthController constructor.
     */
    public function __construct()
    {
        $this->middleware($this->authMiddleware())->except(['login', 'resetPassword', 'forgotPassword', 'verifyEmailChange']);
    }

    /**
     * login
     *
     * @param  LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $loginData = AuthService::getInstance()->attemptLogin($request);
        if ($loginData) {
            return $this->sendResponse($loginData, '', trans('auth.login_success'));
        }

        return $this->sendErrorResponse(trans('auth.failed'), null, ResponseHelper::STATUS_CODE_UNAUTHORIZED);
    }

    /**
     * me
     *
     * @return JsonResponse
     */
    public function me(): JsonResponse
    {
        $user = AuthService::getInstance()->me();
        return $this->sendSuccessResponse($user);
    }

    /**
     * logout
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        AuthService::getInstance()->logout();
        return $this->sendSuccessResponse(true, trans('auth.logout_success'));
    }

    /**
     * resetPassword
     *
     * @param  ResetPasswordRequest $request
     * @return JsonResponse
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $data = AuthService::getInstance()->resetPassword($request->only([
            'mail_address', 'password', 'new_password',
        ]));
        if ($data) {
            return $this->sendResponse($data, '', trans('auth.login_success'));
        }

        return $this->sendErrorResponse(trans('auth.failed'), null, ResponseHelper::STATUS_CODE_UNAUTHORIZED);
    }

    /**
     * forgotPassword
     *
     * @param  ForgotPasswordRequest $request
     * @return JsonResponse
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        AuthService::getInstance()->forgotPassword($request->only(['mail_address']));
        return $this->sendSuccessResponse(true, trans('auth.forgot_password_success'));
    }

    /**
     * verifyEmailChange
     *
     * @param  VerifyEmailChangeRequest $request
     * @return JsonResponse
     */
    public function verifyEmailChange(VerifyEmailChangeRequest $request): JsonResponse
    {
        AuthService::getInstance()->verifyEmailChange($request->only([
            'mail_address', 'token', 'password', 'new_password',
        ]));
        return $this->sendSuccessResponse(true, trans('auth.verify_email_success'));
    }
}
