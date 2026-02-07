@extends('layouts.app')

@section('title', 'Available Courses')

@section('content')
    <div class="bg-slate-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-slate-900 mb-4">Course Catalog</h1>
            <p class="text-lg text-slate-600 mb-8">Browse the specific modules and courses available across our programs.</p>
            
            <!-- Mock Search Bar -->
            <div class="relative max-w-2xl">
                <input type="text" placeholder="Search for courses..." class="w-full pl-12 pr-4 py-4 rounded-xl border border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
                <div class="absolute left-4 top-4 text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $c)
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-slate-100">
                    <div class="flex justify-between items-start mb-4">
                        <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full">
                            {{ $c['program'] }}
                        </span>
                        <span class="text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 line-clamp-2">{{ $c['title'] }}</h3>
                    <p class="text-slate-500 text-sm mb-4">
                        Learn the fundamentals and advanced concepts in this comprehensive course module.
                    </p>
                    <a href="#" class="text-indigo-600 font-medium text-sm hover:text-indigo-800 flex items-center gap-1 group">
                        View Details 
                        <span class="transform group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
