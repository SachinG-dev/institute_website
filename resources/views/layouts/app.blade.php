<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'IAX Institute') - Excellence in Education</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-200 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg transition-transform group-hover:scale-105">I</div>
                        <span class="font-bold text-2xl text-slate-900 tracking-tight">IAX<span class="text-indigo-600">Institute</span></span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">Home</a>
                    <a href="/about" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">About</a>
                    <a href="/programs" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">Programs</a>
                    <a href="/courses" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">Courses</a>
                    <a href="/team" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">Team</a>
                    <a href="/careers" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">Careers</a>
                    <a href="/alumni" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors text-sm uppercase tracking-wide">Alumni</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @if (session('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="text-slate-700 font-medium text-sm hover:text-indigo-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-full text-sm font-medium transition-colors">Logout</button>
                        </form>
                    @elseif (session('student_id'))
                        <a href="{{ route('student.dashboard') }}" class="text-slate-700 font-medium text-sm hover:text-indigo-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-full text-sm font-medium transition-colors">Logout</button>
                        </form>
                    @else
                        <div class="flex items-center gap-2">
                             <a href="{{ route('student.login') }}" class="text-slate-600 hover:text-indigo-600 font-medium text-sm px-3 py-2">Student</a>
                             <a href="{{ route('admin.login') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-full text-sm font-medium hover:bg-indigo-700 shadow-md shadow-indigo-200 transition-all transform hover:-translate-y-0.5">Admin Portal</a>
                        </div>
                    @endif
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-slate-600 hover:text-indigo-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 animate-fade-in-down">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="/" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Home</a>
                <a href="/about" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">About</a>
                <a href="/programs" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Programs</a>
                <a href="/courses" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Courses</a>
                 <a href="/team" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Team</a>
                 <a href="/careers" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Careers</a>
                 <a href="/alumni" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Alumni</a>
                <div class="border-t border-slate-100 my-2 pt-2">
                    @if (session('admin') || session('student_id'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 text-base font-medium text-red-600 hover:bg-red-50 rounded-md">Logout</button>
                        </form>
                    @else
                         <a href="{{ route('student.login') }}" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-50 rounded-md">Student Login</a>
                        <a href="{{ route('admin.login') }}" class="block px-3 py-2 text-base font-medium text-indigo-600 hover:bg-indigo-50 rounded-md">Admin Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-indigo-500 rounded-md flex items-center justify-center text-white font-bold text-lg">I</div>
                        <span class="font-bold text-xl text-white">IAX<span class="text-indigo-400">Institute</span></span>
                    </a>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Empowering the next generation of leaders through world-class education and research.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold mb-4 uppercase text-xs tracking-wider">Academics</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/programs" class="hover:text-white transition-colors">Undergraduate</a></li>
                        <li><a href="/programs" class="hover:text-white transition-colors">Postgraduate</a></li>
                        <li><a href="/courses" class="hover:text-white transition-colors">Course Catalog</a></li>
                        <li><a href="/careers" class="hover:text-white transition-colors">Faculty Careers</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold mb-4 uppercase text-xs tracking-wider">Community</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/team" class="hover:text-white transition-colors">Our Team</a></li>
                        <li><a href="/alumni" class="hover:text-white transition-colors">Alumni Network</a></li>
                        <li><a href="/about" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Events</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-semibold mb-4 uppercase text-xs tracking-wider">Contact</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start gap-2">
                            <span class="text-indigo-400 mt-1">📍</span>
                            <span>123 Innovation Drive,<br>Tech City, TC 90210</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-indigo-400">✉️</span>
                            <a href="mailto:info@iaxinstitute.edu" class="hover:text-white transition-colors">info@iaxinstitute.edu</a>
                        </li>
                        <li class="flex items-center gap-2">
                             <span class="text-indigo-400">📞</span>
                            <span>+1 (555) 123-4567</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} IAX Institute. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
