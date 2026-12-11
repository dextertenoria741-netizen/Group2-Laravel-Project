<x-guest-layout>
    <div style="text-align:center;margin-bottom:8px">
        <h1 style="font-size:24px;font-weight:800">Welcome Back!</h1>
        <p class="vb-muted">Login to continue</p>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-input-label for="email" value="Email" />
        <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
        <x-input-error :messages="$errors->get('email')" />

        <x-input-label for="password" value="Password" />
        <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password" />
        <x-input-error :messages="$errors->get('password')" />

        <div class="vb-row" style="justify-content:space-between;margin:14px 0 20px">
            <label class="vb-check" style="margin:0">
                <input type="checkbox" name="remember"> Remember me
            </label>
            @if (Route::has('password.request'))
                <a class="vb-link" style="font-size:13px" href="{{ route('password.request') }}">Forgot Password?</a>
            @endif
        </div>

        <button type="submit" class="vb-btn">Log In</button>

        <x-social-login />

        <p class="vb-muted" style="text-align:center;margin-top:20px">
            Don't have an account? <a href="{{ route('register') }}" class="vb-link">Sign Up</a>
        </p>
    </form>
</x-guest-layout>
