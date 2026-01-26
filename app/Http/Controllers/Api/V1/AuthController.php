<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Resources\Api\V1\UserResource;
use Cloudinary\Api\Exception\ApiError;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class AuthController extends BaseController
{
    /**
     * @OA\Post(
     *     path="/api/v1/login",
     *     summary="Login a user",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *     @OA\Property(property="email", type="string", format="email", example="example@domain.com"),
     *     @OA\Property(property="password", type="string", format="password", example="yourpassword")
     *     )
     *   ),
     *     @OA\Response(
     *     response=200,
     *     description="Successful login",
     *     @OA\JsonContent(
     *     @OA\Property(property="success", type="boolean", example=true),
     *     @OA\Property(property="data", ref="#/components/schemas/User"),
     *     @OA\Property(
     *     property="extra",
     *     type="object",
     *     @OA\Property(property="token", type="string", example="your_auth_token")
     *     )
     *  )
     * )
     */
    public function login(LoginRequest $request)
    {
        if (!$request->authenticate()) {
            return $this->sendError('Invalid credentials', code: 401);
        }

        return $this->sendResponse(
            UserResource::make(auth()->user()),
            'Login successful',
            extra: [
                'token' => auth()->user()->createToken($request->ip())->plainTextToken,
            ]
        );
    }

    public function register(RegisterRequest $request)
    {
        $user = $request->createUser();

        if (isset($request->image)) {
            try {
                $request->image->storeOnCloudinaryAs('users', 'user_' . $user->id);
                $user->update([
                    'image' => Cloudinary::getPublicId($request->image->getPathInCloudinary()),
                ]);
            } catch (ApiError) {
                return $this->sendError('Image upload failed', code: 500);
            }
        }

        return $this->sendResponse(
            UserResource::make($user),
            'Registration successful',
            extra: [
                'token' => $user->createToken($request->ip())->plainTextToken,
            ]
        );
    }

    public function logout(): void
    {
        $user = auth()->user();
        $user->tokens()->delete();
    }
}
