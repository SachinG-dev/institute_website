@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-slate-900 text-white -mt-8 mb-16 rounded-b-[3rem] shadow-2xl">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/90 to-slate-900/90 mix-blend-multiply z-10"></div>
            <!-- Decorative background pattern -->
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#4f46e5 1px, transparent 1px); background-size: 32px 32px;"></div>
        </div>
        
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="text-center max-w-4xl mx-auto">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-sm font-semibold mb-6 backdrop-blur-sm">
                    Shape Your Future with Excellence
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8 leading-tight">
                    Innovate. Lead. <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-300">Transform the World.</span>
                </h1>
                <p class="text-xl md:text-2xl text-slate-300 mb-10 leading-relaxed font-light">
                    Join IAX Institute, where cutting-edge research meets world-class education. 
                    We empower the next generation of global leaders, thinkers, and creators.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/programs" class="inline-flex justify-center items-center px-8 py-4 border border-transparent text-lg font-medium rounded-full text-indigo-900 bg-white hover:bg-indigo-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Explore Programs
                        <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </a>
                    <a href="/about" class="inline-flex justify-center items-center px-8 py-4 border border-white/30 text-lg font-medium rounded-full text-white hover:bg-white/10 backdrop-blur-sm transition-all">
                        About IAX
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Stats Section -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-24 divide-x divide-slate-200 text-center">
            <div class="p-4">
                <div class="text-4xl font-bold text-indigo-600 mb-2">25+</div>
                <div class="text-sm text-slate-500 uppercase tracking-wide">Years of Excellence</div>
            </div>
            <div class="p-4">
                <div class="text-4xl font-bold text-indigo-600 mb-2">50k+</div>
                <div class="text-sm text-slate-500 uppercase tracking-wide">Alumni Network</div>
            </div>
            <div class="p-4">
                <div class="text-4xl font-bold text-indigo-600 mb-2">120+</div>
                <div class="text-sm text-slate-500 uppercase tracking-wide">Expert Faculty</div>
            </div>
            <div class="p-4">
                <div class="text-4xl font-bold text-indigo-600 mb-2">98%</div>
                <div class="text-sm text-slate-500 uppercase tracking-wide">Placement Rate</div>
            </div>
        </div>

        <!-- Highlights Section -->
        <div class="mb-24">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Why Choose IAX?</h2>
                <div class="w-24 h-1 bg-indigo-600 mx-auto rounded-full"></div>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($highlights as $h)
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all border border-slate-100 group">
                        <div class="w-14 h-14 bg-indigo-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                            <span class="text-2xl group-hover:text-white transition-colors">✨</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-4">{{ $h }}</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Experience world-class education designed to foster critical thinking and innovation. Our commitment to excellence sets you apart.
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Featured Programs -->
        <div class="mb-24">
             <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Featured Programs</h2>
                    <p class="text-slate-600 max-w-2xl">Discover competitive programs curated for the demands of the modern industry.</p>
                </div>
                <a href="/programs" class="hidden md:flex items-center text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">
                    View all programs <span class="ml-2">→</span>
                </a>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($featured as $f)
                    <div class="group relative overflow-hidden rounded-2xl shadow-lg h-96">
                        <div class="absolute inset-0 bg-slate-900 group-hover:scale-105 transition-transform duration-500"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
                        <div class="relative p-8 h-full flex flex-col justify-end">
                            <span class="text-indigo-300 text-sm font-semibold mb-2 uppercase tracking-wider">Program</span>
                            <h3 class="text-2xl font-bold text-white mb-2">{{ $f['title'] }}</h3>
                            <p class="text-slate-300 mb-4 opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                                {{ $f['summary'] }}
                            </p>
                            <a href="/programs" class="inline-flex items-center text-white font-medium group-hover:underline decoration-indigo-400 underline-offset-4">
                                Learn more
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
             <div class="mt-8 text-center md:hidden">
                <a href="/programs" class="inline-flex items-center text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">
                    View all programs <span class="ml-2">→</span>
                </a>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-indigo-600 rounded-3xl p-12 md:p-20 text-center text-white mb-24 shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-3xl md:text-5xl font-bold mb-6">Ready to Start Your Journey?</h2>
                <p class="text-indigo-100 text-lg md:text-xl max-w-2xl mx-auto mb-10">
                    Join a community of innovators and achievers. Apply today to secure your future at IAX Institute.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/student/login" class="bg-white text-indigo-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-slate-100 transition-colors shadow-lg">
                        Apply Now
                    </a>
                    <a href="/courses" class="bg-indigo-700/50 border border-white/30 px-8 py-4 rounded-full font-bold text-lg hover:bg-indigo-700 transition-colors backdrop-blur-sm">
                        Browse Courses
                    </a>
                </div>
            </div>
            <!-- Decorative circles -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-400 opacity-20 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
        </div>

    </div>
@endsection
