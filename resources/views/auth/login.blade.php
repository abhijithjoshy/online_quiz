<x-guest-layout title="Login">
    <h1 class="auth-title">Online Quiz – Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="input-group">
            <span class="icon">User</span>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Username or Email" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 text-sm" />
        </div>

        <!-- Password -->
        <div class="input-group">
            <span class="icon">Lock</span>
            <input type="password" name="password" placeholder="Password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 text-sm" />
        </div>



          <!-- Submit -->
        <button type="submit" class="btn-login">
            Login
        </button>

        
        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot-password">
                Forgot Password?
            </a>
        @endif

      

        <div class="text-sm text-gray-600">
            Not a member?
            <a href="{{ route('register') }}" class="auth-link">Signup</a>
        </div>
    </form>
</x-guest-layout>