<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    /**
     * Register a new admin user.
     * Should be protected — only callable by a super-admin or via a seeder.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'max:255', 'unique:admins,email'],
            'password'              => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()->uncompromised()],
            'password_confirmation' => ['required'],
        ]);

        $admin = Admin::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active'=> true,
        ]);

        Log::info('Admin registered', ['admin_id' => $admin->id, 'email' => $admin->email]);

        $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

        return response()->json([
            'message' => 'Admin registered successfully.',
            'admin'   => $this->formatAdmin($admin),
            'token'   => $token,
        ], 201);
    }

    /**
     * Login an admin user.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $this->checkRateLimit($request);

        $admin = Admin::where('email', $validated['email'])->first();

        if (! $admin || ! Hash::check($validated['password'], $admin->password)) {
            RateLimiter::hit($this->rateLimitKey($request), 60);

            Log::warning('Failed admin login attempt', ['email' => $validated['email'], 'ip' => $request->ip()]);

            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $admin->is_active) {
            return response()->json(['message' => 'Your account has been deactivated.'], 403);
        }

        RateLimiter::clear($this->rateLimitKey($request));

        // Optional: single session only
        $admin->tokens()->delete();

        $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

        $admin->update(['last_login_at' => now()]);

        Log::info('Admin logged in', ['admin_id' => $admin->id, 'ip' => $request->ip()]);

        return response()->json([
            'message' => 'Logged in successfully.',
            'admin'   => $this->formatAdmin($admin),
            'token'   => $token,
        ]);
    }

    /**
     * Logout the current admin user.
     */
    public function logout(Request $request): JsonResponse
    {
        $admin = $request->user();

        if ($request->boolean('all_devices')) {
            $admin->tokens()->delete();
        } else {
            $admin->currentAccessToken()->delete();
        }

        Log::info('Admin logged out', ['admin_id' => $admin->id]);

        return response()->json(['message' => 'Logged out successfully.']);
    }

    /**
     * Return the authenticated admin's profile.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'admin' => $this->formatAdmin($request->user()),
        ]);
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private function checkRateLimit(Request $request): void
    {
        $key = $this->rateLimitKey($request);

        if (RateLimiter::tooManyAttempts($key, $maxAttempts = 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => ["Too many login attempts. Please try again in {$seconds} seconds."],
            ]);
        }
    }

        private function rateLimitKey(Request $request): string
    {
        return 'admin_login:' . $request->ip() . '|' . strtolower((string) $request->input('email'));
    }


    /**
     * Never expose password, remember_token, or internal fields to the API.
     */
       private function formatAdmin(Admin $admin): array
    {
        return [
            'id'            => $admin->id,
            'name'          => $admin->name,
            'email'         => $admin->email,
            'is_active'     => $admin->is_active,
            'last_login_at' => $admin->last_login_at,
            'created_at'    => $admin->created_at,
        ];
    }
}
