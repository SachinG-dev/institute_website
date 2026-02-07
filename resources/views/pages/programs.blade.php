@extends('layouts.app')

@section('title', 'Academic Programs')

@section('content')
    <div class="bg-indigo-900 text-white py-20 mb-12 rounded-b-3xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Academic Programs</h1>
            <p class="text-xl text-indigo-200 max-w-2xl mx-auto">
                Discover a wide range of undergraduate and postgraduate programs designed to prepare you for the challenges of tomorrow.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
        
        <div class="grid gap-8">
            @foreach($programs as $p)
                <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden hover:shadow-2xl transition-all duration-300">
                    <div class="md:flex">
                        <div class="md:w-1/3 bg-slate-100 relative group">
                            <!-- Placeholder visual -->
                            <div class="absolute inset-0 bg-indigo-600/10 group-hover:bg-indigo-600/5 transition-colors"></div>
                            <div class="h-full flex items-center justify-center p-8">
                                <span class="text-6xl">🎓</span>
                            </div>
                        </div>
                        <div class="p-8 md:w-2/3">
                            <div class="uppercase tracking-wide text-sm text-indigo-600 font-semibold mb-1">{{ $p['level'] }}</div>
                            <h2 class="text-2xl font-bold text-slate-900 mb-4">{{ $p['name'] }}</h2>
                            <div class="flex flex-wrap gap-4 text-sm text-slate-500 mb-6">
                                <div class="flex items-center gap-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $p['duration'] }}
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    On Campus
                                </div>
                            </div>
                            <p class="text-slate-600 mb-6">
                                Prepare for a successful career with our comprehensive curriculum, expert faculty, and hands-on learning opportunities.
                            </p>
                            <div class="flex items-center gap-4">
                                <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                                    Apply Now
                                </a>
                                <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-slate-300 text-base font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                                    Download Brochure
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
