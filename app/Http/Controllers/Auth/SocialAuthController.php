<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * "Continue with Google / Facebook" using the plain OAuth2 code flow.
 * No extra composer package needed (uses Laravel's built-in Http client).
 *
 * New accounts created this way are always Pet Owners (role = customer).
 * Existing accounts are matched by email.
 */
class SocialAuthController extends Controller
{
  private const PROVIDERS = ['google'];

    public function redirect(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        $cfg = $this->config($provider);

        if (! $cfg['client_id'] || ! $cfg['client_secret']) {
            return $this->fail(ucfirst($provider).' login is not set up yet. Add its keys to the .env file (see the setup steps).');
        }

        $state = Str::random(40);
        $request->session()->put('oauth_state', $state);

        $url = $provider === 'google'
            ? 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
                'client_id' => $cfg['client_id'],
                'redirect_uri' => $cfg['redirect'],
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'prompt' => 'select_account',
            ])
            : 'https://www.facebook.com/v19.0/dialog/oauth?'.http_build_query([
                'client_id' => $cfg['client_id'],
                'redirect_uri' => $cfg['redirect'],
                'response_type' => 'code',
                'scope' => 'email,public_profile',
                'state' => $state,
            ]);

        return redirect()->away($url);
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        if ($request->has('error') || ! $request->filled('code')) {
            return $this->fail('Login with '.ucfirst($provider).' was cancelled.');
        }

        $expected = $request->session()->pull('oauth_state');
        if (! $expected || ! hash_equals($expected, (string) $request->query('state'))) {
            return $this->fail('Login session expired. Please try again.');
        }

        try {
            $profile = $provider === 'google'
                ? $this->googleProfile($request->query('code'))
                : $this->facebookProfile($request->query('code'));
        } catch (\Throwable $e) {
            Log::warning('Social login failed ('.$provider.'): '.$e->getMessage());

            return $this->fail('Could not log in with '.ucfirst($provider).'. Check your internet connection and the keys in .env, then try again.');
        }

        if (empty($profile['email'])) {
            return $this->fail(ucfirst($provider).' did not share an email address, so we cannot create your account. Please sign up with email instead.');
        }

        $email = strtolower($profile['email']);
        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = new User([
                'name' => $profile['name'] ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Hash::make(Str::random(40)), // never used; they sign in via the provider
                'role' => 'customer',
            ]);
            $user->email_verified_at = now();
            $user->save();
        }

        // Super admins must not log in on the customer/shop site
        if ($user->role === 'super_admin') {
            return $this->fail('This account cannot log in here.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function googleProfile(string $code): array
    {
        $cfg = $this->config('google');

        $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect_uri' => $cfg['redirect'],
            'grant_type' => 'authorization_code',
        ])->throw()->json('access_token');

        $info = Http::withToken($token)
            ->get('https://openidconnect.googleapis.com/v1/userinfo')
            ->throw()->json();

        // Only trust Google emails that Google itself has verified.
        $verified = ($info['email_verified'] ?? false) === true || ($info['email_verified'] ?? '') === 'true';

        return ['email' => $verified ? ($info['email'] ?? null) : null, 'name' => $info['name'] ?? null];
    }

    private function facebookProfile(string $code): array
    {
        $cfg = $this->config('facebook');

        $token = Http::get('https://graph.facebook.com/v19.0/oauth/access_token', [
            'client_id' => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect_uri' => $cfg['redirect'],
            'code' => $code,
        ])->throw()->json('access_token');

        $info = Http::get('https://graph.facebook.com/v19.0/me', [
            'fields' => 'id,name,email',
            'access_token' => $token,
        ])->throw()->json();

        return ['email' => $info['email'] ?? null, 'name' => $info['name'] ?? null];
    }

    private function config(string $provider): array
    {
        $cfg = config("services.$provider", []);
        $cfg['redirect'] = $cfg['redirect'] ?: url("/auth/$provider/callback");

        return $cfg;
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['oauth' => $message]);
    }
}