<?php

namespace App\Services\Auth;

use App\Helpers\ResponseHelper;
use App\Models\User;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\Hash;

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
            $token = auth()->guard('api')->login($user);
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
        auth()->invalidate();
        auth()->guard('api')->logout();
    }

    /**
     * respondWithToken
     *
     * @param  $token
     * @return array
     */
    protected function respondWithToken($token): array
    {
        return [
            'me' => $this->me(),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth()->factory()->getTTL(),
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
            $user = auth()->guard('api')->user();
            $password = $data['old_password'];

            if ($data['confirm_password'] !== $data['new_password']) {
                return ResponseHelper::sendError('Password not match!');
            }

            if (!Hash::check($password, $user->password)) {
                return ResponseHelper::sendError(trans('auth.password'));
            }

            User::find($user->id)->update([
                'password' => $data['new_password'],
            ]);

            $token = auth()->guard('api')->login($user);
            return $this->respondWithToken($token);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
