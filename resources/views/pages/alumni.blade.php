@extends('layouts.app')

@section('title', 'Alumni Network')

@section('content')
    <div class="relative py-20 bg-slate-50 overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-100 rounded-full blur-3xl opacity-50 -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-100 rounded-full blur-3xl opacity-50 translate-y-1/2 -translate-x-1/3"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="text-indigo-600 font-bold tracking-wider uppercase text-sm mb-2 block">Our Legacy</span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6">Alumni Success Stories</h1>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">
                Celebrating the achievements of our graduates who are making a difference across the globe.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <div class="grid md:grid-cols-2 gap-12">
            @foreach($alumni as $a)
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-slate-100 flex flex-col md:flex-row gap-6 items-center md:items-start text-center md:text-left transition-transform hover:-translate-y-1">
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 p-1">
                            <div class="w-full h-full bg-white rounded-full flex items-center justify-center overflow-hidden">
                                <span class="text-4xl">🎓</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <blockquote class="text-slate-600 italic mb-4">
                            "The education I received at IAX Institute laid the foundation for my entire career. It wasn't just about the books; it was about learning how to think."
                        </blockquote>
                        <div class="font-bold text-slate-900 text-lg">{{ $a['name'] }}</div>
                        <div class="text-indigo-600 font-medium">{{ $a['note'] }}</div>
                        <div class="text-slate-400 text-sm mt-1">Class of 2018</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Join Network CTA -->
        <div class="mt-24 bg-slate-900 rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl font-bold mb-4">Are you an Alum?</h2>
            <p class="text-slate-300 mb-8 max-w-2xl mx-auto">
                Connect with fellow graduates, access career resources, and stay updated with institute news.
            </p>
            <a href="#" class="inline-block bg-white text-slate-900 px-8 py-3 rounded-full font-bold hover:bg-indigo-50 transition-colors">
                Join the Network
            </a>
        </div>

    </div>
@endsection
