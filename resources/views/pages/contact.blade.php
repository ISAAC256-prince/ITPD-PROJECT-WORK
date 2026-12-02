@extends('layouts.public')

@section('title', 'Contact us')
@section('description', 'Contact the Smart Waste System team in Kampala, Uganda.')

@section('content')
    <section class="bg-[#f3f5f1]">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-20">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary-700">Get in touch</p>
                <h1 class="mt-3 text-4xl font-bold leading-tight text-gray-950 sm:text-5xl">We’re here to help keep the city moving.</h1>
                <p class="mt-5 text-lg leading-7 text-gray-600">Have a question about the platform or a suggestion for improving local waste services? Reach out to the Smart Waste team.</p>
            </div>

            <div class="mt-10 grid gap-5 lg:grid-cols-[1fr_0.8fr]">
                <section class="card p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-950">Contact details</h2>
                    <p class="mt-2 text-sm leading-6 text-gray-600">For questions about waste services, reporting an issue, or using the platform, email our team with your location and any relevant details so we can direct your enquiry to the right people.</p>
                    <div class="mt-7 space-y-6">
                        <div class="flex gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-primary-50 text-primary-700"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                            <div class="min-w-0">
                                <h3 class="font-bold text-gray-900">Email</h3>
                                <a class="mt-1 break-all text-sm font-medium text-primary-700 hover:text-primary-900" href="mailto:kcca@org.ac.ug">kcca@org.ac.ug</a>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-primary-50 text-primary-700"><i class="fas fa-location-dot" aria-hidden="true"></i></span>
                            <div>
                                <h3 class="font-bold text-gray-900">Location</h3>
                                <p class="mt-1 text-sm text-gray-600">Kampala, Uganda</p>
                            </div>
                        </div>
                    </div>
                </section>

                <aside class="flex flex-col justify-between rounded-lg bg-[#123a2d] p-6 text-white sm:p-8">
                    <div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-md bg-[#d6ef91] text-[#173d2d]"><i class="fas fa-comment-dots" aria-hidden="true"></i></span>
                        <h2 class="mt-5 text-xl font-bold">Report an issue</h2>
                        <p class="mt-2 text-sm leading-6 text-white/70">If you’re a resident, sign in to submit a waste report and follow its status from your dashboard.</p>
                    </div>
                    <a href="{{ route('home') }}" class="mt-8 inline-flex w-fit items-center gap-2 rounded-md bg-[#d6ef91] px-4 py-2.5 text-sm font-bold text-[#173d2d] transition hover:bg-[#c7e77a]">Go to sign in <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </aside>
            </div>
        </div>
    </section>
@endsection
