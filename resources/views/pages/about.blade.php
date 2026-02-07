@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <!-- Header -->
    <div class="bg-slate-50 py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 mb-6">About IAX Institute</h1>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                Building a legacy of knowledge, innovation, and leadership since 1995.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Mission Section -->
        <div class="grid md:grid-cols-2 gap-16 items-center mb-24">
            <div class="relative">
                <div class="absolute inset-0 bg-indigo-600 rounded-2xl transform rotate-3 opacity-10"></div>
                <div class="relative bg-white p-8 rounded-2xl shadow-xl border border-slate-100">
                    <h2 class="text-2xl font-bold text-slate-900 mb-4">Our Mission</h2>
                     <p class="text-lg text-slate-600 leading-relaxed mb-6">
                        {{ $mission }}
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">Excellence Driven</div>
                            <div class="text-sm text-slate-500">Uncompromising quality</div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                 <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">A Tradition of <span class="text-indigo-600">Success</span></h2>
                <p class="text-slate-600 text-lg leading-relaxed mb-6">
                    {{ $history }}
                </p>
                <p class="text-slate-600 leading-relaxed">
                    Over the decades, we have expanded our horizon to include diverse disciplines, state-of-the-art research facilities, and a global alumni network that makes us proud every day. At IAX, we don't just teach the future; we help create it.
                </p>
            </div>
        </div>

        <!-- Values Section -->
        <div class="mb-24">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Core Values</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600 text-2xl">💡</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Innovation</h3>
                    <p class="text-slate-600">Constantly pushing boundaries to find new solutions to global challenges.</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-green-600 text-2xl">🤝</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Integrity</h3>
                    <p class="text-slate-600">Upholding the highest ethical standards in all our academic and professional endeavors.</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6 text-purple-600 text-2xl">🌍</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Community</h3>
                    <p class="text-slate-600">Fostering a supportive, inclusive environment where everyone can thrive.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
