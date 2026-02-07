@extends('layouts.app')

@section('title', 'Our Team')

@section('content')
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
            <h1 class="text-4xl font-bold text-slate-900 mb-4">Meet Our Leadership</h1>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Guided by visionaries and dedicated educators committed to excellence.
            </p>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-slate-900 mb-8 border-b border-slate-200 pb-4">Leadership</h2>
            <div class="grid md:grid-cols-3 gap-12 mb-20">
                @foreach($leadership as $l)
                    <div class="text-center group">
                        <div class="relative w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden bg-slate-200 shadow-inner">
                            <div class="absolute inset-0 bg-slate-300 flex items-center justify-center text-4xl">👤</div>
                            <!-- In a real app, img tag here -->
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $l['name'] }}</h3>
                        <p class="text-indigo-600 font-medium mb-4">{{ $l['role'] }}</p>
                        <p class="text-slate-500 text-sm leading-relaxed max-w-xs mx-auto">
                            Dedicated to steering the institute towards global recognition and academic prowess.
                        </p>
                    </div>
                @endforeach
            </div>

            <h2 class="text-2xl font-bold text-slate-900 mb-8 border-b border-slate-200 pb-4">Faculty Members</h2>
            <div class="grid md:grid-cols-4 gap-8">
                @foreach($faculty as $f)
                     <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition-all text-center">
                        <div class="w-24 h-24 mx-auto bg-indigo-50 rounded-full flex items-center justify-center text-3xl mb-4 text-indigo-300">
                             👨‍🏫
                        </div>
                        <h3 class="font-bold text-slate-900 mb-1">{{ $f['name'] }}</h3>
                        <p class="text-slate-500 text-sm mb-3">{{ $f['title'] }}</p>
                        <a href="#" class="text-indigo-600 text-xs font-semibold uppercase tracking-wide hover:underline">View Profile</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
