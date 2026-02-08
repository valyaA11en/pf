<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * AuthController - контроллер для аутентификации
 */
class AuthController extends Controller
{
    /**
     * Регистрация пользователя
     * POST /api/register
     */
    public function register(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:teacher,student',
                'device_name' => 'nullable|string|max:255',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'is_active' => true,
            ]);

            $deviceName = $validated['device_name'] ?? $request->userAgent() ?? 'auth_token';
            $token = $user->createToken(Str::limit($deviceName, 255))->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Пользователь успешно зарегистрирован',
                'user' => $user,
                'token' => $token,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при регистрации',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Вход пользователя
     * POST /api/login
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
                'device_name' => 'nullable|string|max:255',
            ]);

            $user = User::where('email', $validated['email'])->first();

            if (!$user || !Hash::check($validated['password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Неверные учётные данные',
                ], 401);
            }

            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Аккаунт деактивирован',
                ], 403);
            }

            $deviceName = $validated['device_name'] ?? $request->userAgent() ?? 'auth_token';
            $token = $user->createToken(Str::limit($deviceName, 255))->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Успешно вошли в систему',
                'user' => $user,
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при входе',
            ], 500);
        }
    }

    /**
     * Выход пользователя
     * POST /api/logout
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Успешно вышли из системы',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при выходе',
            ], 500);
        }
    }

    /**
     * Обновить профиль пользователя
     * PUT /api/user
     */
    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'bio' => 'nullable|string|max:2000',
            ]);

            $user = $request->user();
            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Профиль обновлен',
                'user' => $user->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении профиля',
            ], 500);
        }
    }

    /**
     * Смена пароля
     * PUT /api/auth/password
     */
    public function changePassword(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = $request->user();
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Текущий пароль неверен',
                ], 422);
            }

            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            $currentToken = $request->user()->currentAccessToken();
            $request->user()->tokens()
                ->when($currentToken, fn($q) => $q->where('id', '!=', $currentToken->id))
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Пароль обновлен',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при смене пароля',
            ], 500);
        }
    }

    /**
     * Список активных сессий
     * GET /api/auth/sessions
     */
    public function sessions(Request $request): JsonResponse
    {
        $currentToken = $request->user()->currentAccessToken();
        $tokens = $request->user()->tokens()
            ->orderByDesc('last_used_at')
            ->get()
            ->map(function ($token) use ($currentToken) {
                return [
                    'id' => $token->id,
                    'name' => $token->name,
                    'last_used_at' => optional($token->last_used_at)->toDateTimeString(),
                    'created_at' => optional($token->created_at)->toDateTimeString(),
                    'current' => $currentToken && $token->id === $currentToken->id,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $tokens,
        ]);
    }

    /**
     * Завершить одну сессию
     * DELETE /api/auth/sessions/{tokenId}
     */
    public function revokeSession(Request $request, int $tokenId): JsonResponse
    {
        $currentToken = $request->user()->currentAccessToken();
        if ($currentToken && $currentToken->id === $tokenId) {
            return response()->json([
                'success' => false,
                'message' => 'Нельзя завершить текущую сессию',
            ], 422);
        }

        $token = $request->user()->tokens()->where('id', $tokenId)->first();
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Сессия не найдена',
            ], 404);
        }

        $token->delete();

        return response()->json([
            'success' => true,
            'message' => 'Сессия завершена',
        ]);
    }

    /**
     * Завершить все сессии, кроме текущей
     * DELETE /api/auth/sessions
     */
    public function revokeOtherSessions(Request $request): JsonResponse
    {
        $currentToken = $request->user()->currentAccessToken();
        $deleted = $request->user()->tokens()
            ->when($currentToken, fn($q) => $q->where('id', '!=', $currentToken->id))
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Сессии завершены',
            'count' => $deleted,
        ]);
    }

    /**
     * Удалить аккаунт
     * DELETE /api/auth/account
     */
    public function destroyAccount(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'password' => 'required|string',
            ]);

            $user = $request->user();
            if (!Hash::check($validated['password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Пароль неверен',
                ], 422);
            }

            $user->tokens()->delete();
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Аккаунт удален',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении аккаунта',
            ], 500);
        }
    }
}
