<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\LoginResponse as FortifyLoginResponse;
use Laravel\Socialite\Facades\Socialite;

class UserAuthController extends Controller
{
    /** After login, send user by role */
    public function redirectAfterLogin(): RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('editor')) {
            return redirect()->route('editor.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    /** Admin dashboard */
    public function adminDashboard()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Access denied. Admin role required.');
        }

        $totalUsers    = User::count();
        $totalPosts    = 0;
        $totalComments = 0;
        $recentUsers   = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalPosts', 'totalComments', 'recentUsers'));
    }

    /** Editor dashboard */
    public function editorDashboard()
    {
        if (!Auth::user()->hasAnyRole(['editor', 'admin'])) {
            abort(403, 'Access denied. Editor role required.');
        }

        $userPosts  = 0;
        $totalViews = 0;

        return view('editor.dashboard', compact('userPosts', 'totalViews'));
    }

    /** User dashboard */
    public function userDashboard()
    {
        $savedPosts = 0;
        $likedPosts = 0;
        $comments   = 0;

        return view('user.dashboard', compact('savedPosts', 'likedPosts', 'comments'));
    }

    /** OAuth: redirect to provider (google|github) */
    public function redirectToProvider(string $provider)
    {
        $scopes = $provider === 'github'
            ? ['read:user', 'user:email']
            : ['openid', 'email', 'profile'];

        return Socialite::driver($provider)->scopes($scopes)->redirect();
    }

    /** OAuth: handle callback, create/link user, login, redirect by role */
    public function handleProviderCallback(string $provider)
    {
        // If you hit “Invalid state” locally, keep ->stateless() while developing
        $oauth = Socialite::driver($provider)->stateless()->user();

        // Get email (GitHub can hide it; ensure user:email scope)
        $email = $oauth->getEmail();
        if (!$email) {
            abort(422, ucfirst($provider).' did not return an email. Please add a public email to your '.$provider.' account or grant the user:email scope.');
        }

        // 1) Try find by provider + id
        $user = User::where('provider', $provider)
            ->where('provider_id', $oauth->getId())
            ->first();

        // 2) Else link to existing user by email
        if (!$user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                $user->provider    = $provider;
                $user->provider_id = $oauth->getId();

                if (empty($user->name)) {
                    $user->name = $oauth->getName() ?: $oauth->getNickname() ?: 'User '.Str::random(6);
                }

                if (empty($user->avatar) && $oauth->getAvatar()) {
                    $user->avatar = $oauth->getAvatar();
                }

                if (is_null($user->email_verified_at)) {
                    $user->email_verified_at = now();
                }

                $user->save();
            }
        }

        // 3) Else create a brand-new user
        if (!$user) {
            $user = User::create([
                'name'              => $oauth->getName() ?: $oauth->getNickname() ?: 'User '.Str::random(6),
                'email'             => $email,
                'password'          => null, // nullable per your migration
                'provider'          => $provider,
                'provider_id'       => $oauth->getId(),
                'avatar'            => $oauth->getAvatar(),
                'email_verified_at' => now(), // optional
            ]);

            if (!$user->roles()->exists()) {
                $user->assignRole('reader'); // default role
            }
        }

        Auth::login($user, true);

        // Your custom Fortify LoginResponse sends them by role
        return app(FortifyLoginResponse::class)->toResponse(request());
    }

    /** Unlink OAuth (optional route you added) */
    public function unlinkOAuthAccount(Request $request)
    {
        $request->validate(['provider' => 'required|in:google,github']);

        $user = $request->user();

        if ($user->provider === $request->provider) {
            $user->provider = null;
            $user->provider_id = null;
            $user->save();

            return back()->with('status', ucfirst($request->provider).' account unlinked.');
        }

        return back()->with('status', 'No linked '.$request->provider.' account to unlink.');
    }

    /** Get linked OAuth info (optional route you added) */
    public function getOAuthUserInfo(Request $request)
    {
        $u = $request->user();

        return response()->json([
            'provider'    => $u->provider,
            'provider_id' => $u->provider_id,
            'avatar'      => $u->avatar,
            'name'        => $u->name,
            'email'       => $u->email,
        ]);
    }
}
