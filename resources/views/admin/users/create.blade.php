@extends('layouts.dashboard')

@section('title', 'Create Admin Account')

@section('content')
    <div class="card max-w-2xl">
        <h2 class="text-xl font-bold text-gray-950">Create an admin account</h2>
        <p class="mt-2 text-sm leading-6 text-gray-600">Admin accounts can manage bins, collections, fleet records, and reports. Only an existing admin can create one.</p>

        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="name" class="input-label">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required class="input-field @error('name') input-error @enderror">
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="input-label">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="input-field @error('email') input-error @enderror">
                    @error('email')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="input-label">Phone <span class="font-normal text-gray-400">(optional)</span></label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="input-field @error('phone') input-error @enderror">
                    @error('phone')<p class="error-text">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="input-label">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="input-field @error('password') input-error @enderror">
                    @error('password')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="input-label">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="input-field">
                </div>
            </div>

            <button type="submit" class="btn-primary py-3">Create admin account</button>
        </form>
    </div>
@endsection
