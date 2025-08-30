<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        // Handle JSON requests (API)
        if ($request->wantsJson()) {
            return new JsonResponse([], 200);
        }

        // Role-based redirection
        if ($user->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard'));
        }
        
        if ($user->hasRole('editor')) {
            return redirect()->intended(route('editor.dashboard'));
        }
        
        // Default redirect for readers or users without specific roles
        return redirect()->intended(route('user.dashboard'));
    }
}