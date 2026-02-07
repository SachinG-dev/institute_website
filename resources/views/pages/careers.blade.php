@extends('layouts.app')

@section('title', 'Careers at IAX')

@section('content')
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white py-20 mb-12 rounded-2xl shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between">
            <div class="mb-8 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Join Our Team</h1>
                <p class="text-xl text-slate-300 max-w-xl">
                    Be a part of a vibrant academic community dedicated to excellence and innovation.
                </p>
            </div>
            <div>
                 <a href="#openings" class="bg-indigo-500 hover:bg-indigo-600 text-white px-8 py-4 rounded-full font-bold transition-all shadow-lg transform hover:-translate-y-1">
                    View Openings
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
        
        <div class="grid md:grid-cols-3 gap-8 mb-16">
            <div class="p-6 bg-white rounded-xl shadow-sm border border-slate-100">
                <div class="text-3xl mb-4">🌟</div>
                <h3 class="font-bold text-slate-900 mb-2">World-Class Facilities</h3>
                <p class="text-slate-600 text-sm">Access to state-of-the-art labs, libraries, and research centers.</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-sm border border-slate-100">
                <div class="text-3xl mb-4">📈</div>
                <h3 class="font-bold text-slate-900 mb-2">Growth Opportunities</h3>
                <p class="text-slate-600 text-sm">Continuous professional development and career advancement paths.</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-sm border border-slate-100">
                <div class="text-3xl mb-4">🤲</div>
                <h3 class="font-bold text-slate-900 mb-2">Inclusive Culture</h3>
                <p class="text-slate-600 text-sm">A diverse and welcoming environment for all faculty and staff.</p>
            </div>
        </div>

        <h2 id="openings" class="text-3xl font-bold text-slate-900 mb-8">Current Openings</h2>
        
        <div class="space-y-4">
            @foreach($jobs as $j)
                <div class="bg-white p-6 rounded-xl border border-slate-200 hover:border-indigo-300 transition-colors flex flex-col md:flex-row md:items-center justify-between group">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $j['title'] }}</h3>
                        <div class="flex items-center gap-4 text-sm text-slate-500 mt-2">
                             <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Main Campus
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $j['location'] }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="#" class="inline-flex items-center font-semibold text-indigo-600 hover:text-indigo-800">
                            Apply Details
                            <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
