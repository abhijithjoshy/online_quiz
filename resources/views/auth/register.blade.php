<x-guest-layout title="Signup">
    <h1 class="auth-title">Online Quiz – Signup</h1>

    <div class="text-center text-sm text-gray-600 mb-6">
        Create an account
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="input-group">
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Username" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-600 text-sm" />
        </div>

        <!-- Email -->
        <div class="input-group">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 text-sm" />
        </div>

        <!-- Password -->
        <div class="input-group">
            <input type="password" name="password" placeholder="New password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 text-sm" />
        </div>

        <!-- Confirm Password -->
        <div class="input-group">
            <input type="password" name="password_confirmation" placeholder="New password (repeat)" required />
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-register">
            CREATE ACCOUNT
        </button>

        <div class="text-center text-sm text-gray-600 mt-4">
            <a href="{{ route('login') }}" class="auth-link">Cancel</a>
        </div>
    </form>
</x-guest-layout>