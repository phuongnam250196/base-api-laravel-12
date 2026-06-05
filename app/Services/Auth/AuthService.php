<?php

namespace App\Services\Auth;

use App\Helpers\ResponseHelper;
use App\Mail\MailVerifyChangePassword;
use App\Models\User;
use App\Services\BaseService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthService extends BaseService
{
    public function makeNewQuery()
    {
    }

    /**
     * me
     *
     * @return User | null
     */
    public function me(): User | null
    {
        return auth()->guard('api')->user();
    }

    /**
     * attemptLogin
     *
     * @param  $request
     * @return array
     */
    public function attemptLogin($request): array | null
    {
        try {
            $user = User::where('mail_address', $request->get('mail_address'))->first();
            $password = $request->get('password');

            if (!$user || !Hash::check($password, $user->password)) {
                return null;
            }
            /** @var \App\Models\User $user */
            /** @var \PHPOpenSourceSaver\JWTAuth\JWTGuard $guard */
            $guard = auth()->guard('api');
            $token = $guard->login($user);
            return $this->respondWithToken($token);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * logout
     *
     * @return void
     */
    public function logout(): void
    {
        /** @var \PHPOpenSourceSaver\JWTAuth\JWTGuard $guard */
        $guard = auth()->guard('api');
        $guard->invalidate();
        $guard->logout();
    }

    /**
     * respondWithToken
     *
     * @param  $token
     * @return array
     */
    protected function respondWithToken($token): array
    {
        /** @var \PHPOpenSourceSaver\JWTAuth\JWTGuard $guard */
        $guard = auth()->guard('api');

        return [
            'me' => $this->me(),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $guard->factory()->getTTL(),
        ];
    }

    /**
     * changePassword
     *
     * @param  array $data
     * @return array
     */
    public function changePassword(array $data): array
    {
        try {
            /** @var \App\Models\User $user */
            $user = auth()->guard('api')->user();
            $password = $data['old_password'];

            if (!$user || $data['confirm_password'] !== $data['new_password']) {
                return ResponseHelper::sendError('Password not match!');
            }

            if (!Hash::check($password, $user->password)) {
                return ResponseHelper::sendError(trans('auth.password'));
            }

            User::find($user->id)->update([
                'password' => $data['new_password'],
            ]);

            /** @var \PHPOpenSourceSaver\JWTAuth\JWTGuard $guard */
            $guard = auth()->guard('api');
            $token = $guard->login($user);
            return $this->respondWithToken($token);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * resetPassword
     *
     * @param  array $data
     * @return array
     */
    public function resetPassword(array $data): bool | array
    {
        try {
            $user = User::where('mail_address', $data['mail_address'])->first();

            if (!$user) {
                return $this->sendError(trans('auth.mail_address'));
            }

            if (!Hash::check($data['password'], $user->password)) {
                return $this->sendError(trans('auth.password'));
            }

            $user->update([
                'password' => bcrypt($data['new_password']),
            ]);

            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * forgotPassword
     *
     * @param  array $data
     * @return array | bool
     */
    public function forgotPassword(array $data): array | bool
    {
        try {
            $user = User::where('mail_address', $data['mail_address'])->first();

            if (!$user) {
                return $this->sendError(trans('auth.mail_address'));
            }

            $plainToken = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                [
                    'mail_address' => $user->mail_address,
                ],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => now(),
                ]
            );
            $resetUrl = config('app.fe_url') . '/verify-email-change?token=' . urlencode($plainToken);

            Mail::to($user->mail_address)->send(
                new MailVerifyChangePassword(
                    'パスワード変更認証',
                    [
                        'mail_address' => $user->mail_address,
                        'resetUrl' => $resetUrl,
                        'expiredMinutes' => config('length.expire'),
                    ]
                )
            );

            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * verifyEmailChange
     *
     * @param  array $data
     * @return array | bool
     */
    public function verifyEmailChange(array $data): array | bool
    {
        try {
            $user = User::where('mail_address', $data['mail_address'])->first();

            if (!$user) {
                return ResponseHelper::sendError(trans('auth.mail_address'));
            }

            $record = DB::table('password_reset_tokens')
                ->where('mail_address', $data['mail_address'])
                ->first();

            if (!$record) {
                return $this->sendError('Token không tồn tại');
            }

            if (Carbon::parse($record->created_at)->addMinutes(config('length.expire'))->isPast()) {
                DB::table('password_reset_tokens')
                    ->where('mail_address', $data['mail_address'])
                    ->delete();

                return $this->sendError('Token đã hết hạn.');
            }

            if (!Hash::check($data['token'], $record->token)) {
                return $this->sendError('Token không hợp lệ.');
            }
            DB::table('password_reset_tokens')
                ->where('mail_address', $data['mail_address'])
                ->delete();

            return $user;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
