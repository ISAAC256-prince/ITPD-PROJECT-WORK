@extends('layouts.public')

@section('title', 'About us')
@section('description', 'Learn how the Smart Waste System helps Kampala communities coordinate smarter waste collection.')

@section('content')
    <section class="auth-grid overflow-hidden bg-[#123a2d] text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-24">
            <div class="page-enter">
                <p class="mb-4 text-xs font-bold uppercase tracking-[0.2em] text-[#d6ef91]">About Smart Waste</p>
                <h1 class="max-w-3xl text-4xl font-bold leading-tight sm:text-5xl">Cleaner streets start with better information.</h1>
                <p class="mt-6 max-w-2xl text-base leading-7 text-white/75 sm:text-lg">Smart Waste is a waste-management platform designed to help Kampala communities and collection teams see what needs attention and respond more effectively.</p>
            </div>
            <div class="relative rounded-xl border border-white/15 bg-white/5 p-7 sm:p-9">
                <span class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-[#d6ef91] text-xl text-[#173d2d]"><i class="fas fa-leaf" aria-hidden="true"></i></span>
                <h2 class="text-xl font-bold">A more connected city</h2>
                <p class="mt-3 leading-7 text-white/70">Useful information brings residents, administrators and waste collectors together around a shared goal: healthier, cleaner neighbourhoods.</p>
                <div class="mt-7 border-t border-white/15 pt-5 text-sm font-semibold text-[#d6ef91]">People first <span class="px-2 text-white/40">·</span> Practical technology <span class="px-2 text-white/40">·</span> Cleaner communities</div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-20">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary-700">What we do</p>
            <h2 class="mt-3 text-3xl font-bold text-gray-950">Make waste operations easier to understand and act on.</h2>
            <p class="mt-4 leading-7 text-gray-600">The system brings everyday waste-management tasks into one place, helping teams move from scattered updates to clear, actionable information.</p>
        </div>
        <div class="mt-9 grid gap-5 md:grid-cols-3">
            <article class="card">
                <span class="flex h-11 w-11 items-center justify-center rounded-md bg-primary-50 text-primary-700"><i class="fas fa-binoculars" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-bold text-gray-950">See what needs attention</h3>
                <p class="mt-2 text-sm leading-6 text-gray-600">View bin status and community reports to help teams identify collection priorities.</p>
            </article>
            <article class="card">
                <span class="flex h-11 w-11 items-center justify-center rounded-md bg-primary-50 text-primary-700"><i class="fas fa-route" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-bold text-gray-950">Coordinate collections</h3>
                <p class="mt-2 text-sm leading-6 text-gray-600">Organize pickups and keep collection teams informed about assigned work.</p>
            </article>
            <article class="card">
                <span class="flex h-11 w-11 items-center justify-center rounded-md bg-primary-50 text-primary-700"><i class="fas fa-people-group" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-bold text-gray-950">Support community action</h3>
                <p class="mt-2 text-sm leading-6 text-gray-600">Give residents a way to report waste issues and help their neighbourhoods get noticed.</p>
            </article>
        </div>
    </section>

    <section class="bg-[#edf7f1]">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 py-12 sm:px-8 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-950">Be part of a cleaner Kampala.</h2>
                <p class="mt-2 text-gray-600">Join the platform or get in touch with the team.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn-primary">Create an account</a>
                <a href="{{ route('contact') }}" class="inline-flex items-center rounded-md border border-primary-700 px-4 py-2 font-semibold text-primary-800 transition hover:bg-white">Contact us</a>
            </div>
        </div>
    </section>
@endsection
