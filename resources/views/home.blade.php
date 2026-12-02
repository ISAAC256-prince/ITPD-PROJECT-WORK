<x-guest-layout>
    <div class="mb-8">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-primary-700">Welcome to Smart Waste Kampala</p>
        <h1 class="text-3xl font-bold tracking-tight text-gray-950">Create your resident account</h1>
        <p class="mt-2 text-sm text-gray-500">Join your community to report local waste issues and follow their progress.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="resident-name" class="input-label">Full name</label>
            <input id="resident-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus class="input-field @error('name') input-error @enderror">
            @error('name')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="resident-email" class="input-label">Email address</label>
                <input id="resident-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="input-field @error('email') input-error @enderror">
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="resident-phone" class="input-label">Phone <span class="font-normal text-gray-400">(optional)</span></label>
                <input id="resident-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="input-field @error('phone') input-error @enderror">
                @error('phone')<p class="error-text">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="resident-address" class="input-label">Area or address <span class="font-normal text-gray-400">(optional)</span></label>
            <input id="resident-address" name="address" type="text" value="{{ old('address') }}" autocomplete="street-address" placeholder="e.g. Wandegeya, Kampala" class="input-field @error('address') input-error @enderror">
            @error('address')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="resident-password" class="input-label">Password</label>
                <input id="resident-password" name="password" type="password" autocomplete="new-password" required class="input-field @error('password') input-error @enderror">
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="resident-password-confirmation" class="input-label">Confirm password</label>
                <input id="resident-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="input-field">
            </div>
        </div>

        <button type="submit" class="btn-primary w-full py-3">
            Create resident account <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i>
        </button>
    </form>

    <div class="my-8 flex items-center gap-4" aria-hidden="true">
        <span class="h-px flex-1 bg-gray-200"></span>
        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Already registered?</span>
        <span class="h-px flex-1 bg-gray-200"></span>
    </div>

    <section aria-labelledby="sign-in-heading">
        <h2 id="sign-in-heading" class="text-2xl font-bold tracking-tight text-gray-950">Sign in</h2>
        <p class="mt-2 text-sm text-gray-500">Use your account to continue.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-5">
            @csrf

            <div>
                <label for="login-email" class="input-label">Email address</label>
                <input id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required class="input-field @error('email') input-error @enderror">
                @error('email')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div>
                <div class="mb-1 flex items-center justify-between gap-3">
                    <label for="login-password" class="input-label mb-0">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-primary-700 hover:text-primary-900">Forgot password?</a>
                </div>
                <input id="login-password" name="password" type="password" autocomplete="current-password" required class="input-field @error('password') input-error @enderror">
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-gray-600">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" name="remember">
                <span>Remember me</span>
            </label>

            <button type="submit" class="btn-secondary w-full py-3">
                Sign in <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i>
            </button>
        </form>
    </section>
</x-guest-layout>
