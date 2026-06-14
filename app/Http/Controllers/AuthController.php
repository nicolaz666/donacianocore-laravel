<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'] ?? '',
            'password' => Hash::make($data['password']),
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
        ]);

        return response()->json([
            'user' => new UserResource($user),
            ...$this->issueTokens($user),
            'message' => 'Usuario registrado exitosamente',
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        $user = User::where('username', $credentials['username'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'non_field_errors' => ['Credenciales inválidas'],
            ]);
        }

        return response()->json([
            'user' => new UserResource($user),
            ...$this->issueTokens($user),
            'message' => 'Login exitoso',
        ]);
    }

    public function logout(Request $request)
    {
        $request->validate(['refresh' => ['nullable', 'string']]);

        $refresh = $request->input('refresh');

        if ($refresh) {
            try {
                JWTAuth::setToken($refresh)->invalidate();
            } catch (\Throwable $e) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
        }

        return response()->json(['message' => 'Logout exitoso']);
    }

    public function profile(Request $request)
    {
        return new UserResource($request->user());
    }

    public function refresh(Request $request)
    {
        $request->validate(['refresh' => ['required', 'string']]);

        try {
            $payload = JWTAuth::setToken($request->input('refresh'))->getPayload();
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Token de refresco inválido o expirado'], 401);
        }

        if ($payload->get('token_type') !== 'refresh') {
            return response()->json(['error' => 'Token de refresco inválido'], 401);
        }

        $user = User::find($payload->get('sub'));

        if (! $user) {
            return response()->json(['error' => 'Usuario no encontrado'], 401);
        }

        $access = auth('api')->claims(['token_type' => 'access'])
            ->setTTL((int) config('jwt.ttl'))
            ->login($user);

        return response()->json(['access' => $access]);
    }

    /**
     * @return array{access: string, refresh: string}
     */
    protected function issueTokens(User $user): array
    {
        $access = auth('api')->claims(['token_type' => 'access'])
            ->setTTL((int) config('jwt.ttl'))
            ->login($user);

        $refresh = auth('api')->claims(['token_type' => 'refresh'])
            ->setTTL((int) config('jwt.refresh_ttl'))
            ->login($user);

        return ['access' => $access, 'refresh' => $refresh];
    }
}
