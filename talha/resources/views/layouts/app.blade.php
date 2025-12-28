<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    {{-- SEO Meta Tags --}}
    <title>{{ $seo['title'] ?? 'Professional Web Designer & Developer Portfolio' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Expert web designer and developer specializing in Laravel, PHP, WordPress, and modern web technologies. Custom web solutions for businesses.' }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? 'web designer, web developer, laravel developer, php development, wordpress expert, full stack developer' }}">
    <meta name="author" content="{{ $seo['author'] ?? 'Your Name' }}">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ $seo['url'] ?? url()->current() }}">
    
    {{-- Additional SEO --}}
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    <meta name="distribution" content="global">
    <meta name="rating" content="general">
    
    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $seo['url'] ?? url()->current() }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'Professional Web Designer & Developer Portfolio' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'Expert web designer and developer specializing in Laravel, PHP, WordPress, and modern web technologies.' }}">
    <meta property="og:image" content="{{ $seo['image'] ?? asset('images/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="{{ $seo['site_name'] ?? 'Portfolio' }}">
    
    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@yourusername">
    <meta name="twitter:creator" content="@yourusername">
    <meta name="twitter:url" content="{{ $seo['url'] ?? url()->current() }}">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'Professional Web Designer & Developer Portfolio' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? 'Expert web designer and developer specializing in Laravel, PHP, WordPress, and modern web technologies.' }}">
    <meta name="twitter:image" content="{{ $seo['image'] ?? asset('images/og-image.jpg') }}">
    
    {{-- Favicon & App Icons --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#000000">
    
    {{-- Preconnect for Performance --}}
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Styles --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Tailwind CSS CDN with custom config --}}
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            'sans': ['Inter', 'system-ui', 'sans-serif'],
                        },
                        animation: {
                            'float': 'float 6s ease-in-out infinite',
                            'pulse-slow': 'pulse 3s ease-in-out infinite',
                            'slide-up': 'slide-up 0.5s ease-out',
                        },
                        keyframes: {
                            float: {
                                '0%, 100%': { transform: 'translateY(0)' },
                                '50%': { transform: 'translateY(-10px)' },
                            },
                            'slide-up': {
                                '0%': { transform: 'translateY(20px)', opacity: '0' },
                                '100%': { transform: 'translateY(0)', opacity: '1' },
                            }
                        }
                    }
                }
            }
        </script>
    @endif
    
    {{-- Schema.org Structured Data --}}
    @if(isset($schema))
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endif
    
    {{-- Custom CSS --}}
    <style>
        :root {
            --primary-color: #3B82F6;
            --secondary-color: #8B5CF6;
            --accent-color: #10B981;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1f2937;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }
        
        /* Glass effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Shine effect */
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        
        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(30deg);
            transition: transform 0.6s;
        }
        
        .shine-effect:hover::after {
            transform: rotate(30deg) translate(20%, 20%);
        }
        
        /* Loading animation */
        .loading-dots:after {
            content: ' .';
            animation: dots 1.5s steps(5, end) infinite;
        }
        
        @keyframes dots {
            0%, 20% { content: ' .'; }
            40% { content: ' ..'; }
            60% { content: ' ...'; }
            80%, 100% { content: ''; }
        }
    </style>
</head>
<body class="antialiased bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
    
    {{-- Navigation --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 backdrop-blur-md shadow-lg" style="background-color: #161f2d;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Logo --}}
                <div class="flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-white hover:text-blue-400 transition-colors">
                        <span class="gradient-text font-extrabold">Web Developer</span>
                    </a>
                </div>
                
                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" 
                       class="text-gray-300 hover:text-white font-medium transition-colors relative group">
                        Home
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('about') }}" 
                       class="text-gray-300 hover:text-white font-medium transition-colors relative group">
                        About
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('services') }}" 
                       class="text-gray-300 hover:text-white font-medium transition-colors relative group">
                        Services
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="text-gray-300 hover:text-white font-medium transition-colors relative group">
                        Contact
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    
                    {{-- CTA Button --}}
                    <a href="{{ route('contact') }}" 
                       class="ml-4 px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-0.5">
                        Hire Me
                    </a>
                </div>
                
                {{-- Mobile Menu Button --}}
                <div class="md:hidden">
                    <button id="mobile-menu-button" type="button" class="text-gray-300 hover:text-white focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
            
            {{-- Mobile Menu --}}
            <div id="mobile-menu" class="md:hidden hidden animate-slide-up">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('home') }}" 
                       class="block px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                        <i class="fas fa-home mr-2 w-5"></i> Home
                    </a>
                    <a href="{{ route('about') }}" 
                       class="block px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                        <i class="fas fa-user mr-2 w-5"></i> About
                    </a>
                    <a href="{{ route('services') }}" 
                       class="block px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                        <i class="fas fa-code mr-2 w-5"></i> Services
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="block px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                        <i class="fas fa-envelope mr-2 w-5"></i> Contact
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="block px-3 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg text-center mt-4">
                        Hire Me
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    {{-- Main Content --}}
    <main class="pt-16">
        @yield('content')
    </main>
    
    {{-- Back to Top Button --}}
    <button id="back-to-top" 
            class="fixed bottom-8 right-8 w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 text-white rounded-full shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-300 z-40 hidden">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    {{-- Footer --}}
    <footer class="bg-black text-white mt-20">
        {{-- Wave Divider --}}
        <div class="w-full overflow-hidden">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-12">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" 
                      opacity=".25" 
                      class="fill-current text-black"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" 
                      opacity=".5" 
                      class="fill-current text-black"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" 
                      class="fill-current text-black"></path>
            </svg>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 mb-12">
                {{-- Brand Section --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-3 mb-6">
                        <span class="text-2xl font-bold gradient-text">Web Developer</span>
                    </div>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        Professional web designer and developer specializing in creating modern, responsive, and high-performance websites and applications. Expert in Laravel, PHP, WordPress, and modern web technologies.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" 
                           class="w-10 h-10 bg-gray-800 hover:bg-[#1877F2] rounded-full flex items-center justify-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" 
                           class="w-10 h-10 bg-gray-800 hover:bg-[#1DA1F2] rounded-full flex items-center justify-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" 
                           class="w-10 h-10 bg-gray-800 hover:bg-[#0077B5] rounded-full flex items-center justify-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" 
                           class="w-10 h-10 bg-gray-800 hover:bg-[#333] rounded-full flex items-center justify-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" 
                           class="w-10 h-10 bg-gray-800 hover:bg-[#E4405F] rounded-full flex items-center justify-center transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                {{-- Quick Links --}}
                <div>
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-link mr-2 text-blue-400"></i> Quick Links
                    </h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('home') }}" 
                               class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 group-hover:text-blue-400 transition-colors"></i>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}" 
                               class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 group-hover:text-blue-400 transition-colors"></i>
                                About Me
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('services') }}" 
                               class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 group-hover:text-blue-400 transition-colors"></i>
                                Services
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" 
                               class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                <i class="fas fa-chevron-right text-xs mr-2 group-hover:text-blue-400 transition-colors"></i>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>
                
                {{-- Services --}}
                <div>
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-cogs mr-2 text-purple-400"></i> Services
                    </h3>
                    <ul class="space-y-3">
                        @php
                            $footerServices = ['Web Design', 'Web Development', 'PHP Development', 'Laravel Development', 'WordPress Development', 'POS System'];
                        @endphp
                        
                        @foreach($footerServices as $service)
                        <li>
                            <a href="{{ route('services') }}#{{ Str::slug($service) }}" 
                               class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                <i class="fas fa-check text-xs mr-2 text-green-400 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                {{ $service }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                {{-- Contact Info --}}
                <div>
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-envelope mr-2 text-green-400"></i> Contact Info
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-envelope text-blue-400"></i>
                            </div>
                            <div>
                                <span class="text-sm text-gray-400">Email</span>
                                <a href="mailto:socialit470@gmail.com" 
                                   class="text-white hover:text-blue-400 transition-colors block">
                                    socialit470@gmail.com
                                </a>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-phone text-green-400"></i>
                            </div>
                            <div>
                                <span class="text-sm text-gray-400">Phone</span>
                                <a href="tel:+923329911276" 
                                   class="text-white hover:text-green-400 transition-colors block">
                                    +923329911276
                                </a>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-red-400"></i>
                            </div>
                            <div>
                                <span class="text-sm text-gray-400">Location</span>
                                <span class="text-white block">Peshawar University Town Pakistan</span>
                            </div>
                        </li>
                    </ul>
                    
                    {{-- Newsletter --}}
                    <div class="mt-8">
                        <h4 class="text-lg font-semibold mb-3">Stay Updated</h4>
                        <form class="flex">
                            <input type="email" 
                                   placeholder="Your email" 
                                   class="flex-1 px-4 py-2 bg-gray-800 border border-gray-700 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" 
                                    class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-r-lg hover:shadow-lg transition-shadow">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            {{-- Divider --}}
            <div class="border-t border-gray-800 my-8"></div>
            
            {{-- Bottom Bar --}}
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <p class="text-gray-400 text-sm">
                        &copy; {{ date('Y') }} <span class="font-semibold text-white">Web Developer</span>. All rights reserved.
                    </p>
                </div>
                
                <div class="flex flex-wrap justify-center gap-6 text-sm">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        Privacy Policy
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        Terms of Service
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        Cookie Policy
                    </a>
                    <a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition-colors">
                        Contact
                    </a>
                </div>
            </div>
            
            {{-- Tech Stack --}}
            <div class="mt-8 pt-8 border-t border-gray-800">
                <p class="text-center text-gray-500 text-sm">
                    Built with <i class="fas fa-heart text-red-500 mx-1"></i> using 
                    <span class="text-blue-400">Laravel</span>, 
                    <span class="text-cyan-400">Tailwind CSS</span>, 
                    <span class="text-green-400">Vue.js</span>, 
                    <span class="text-yellow-400">PHP</span> & 
                    <span class="text-purple-400">MySQL</span>
                </p>
            </div>
        </div>
    </footer>
    
    {{-- JavaScript --}}
    <script>
        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                    mobileMenu.classList.add('hidden');
                }
            });
        }
        
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        let lastScroll = 0;
        
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            // Add/remove shadow on scroll
            if (currentScroll > 10) {
                navbar.classList.add('shadow-xl');
            } else {
                navbar.classList.remove('shadow-xl');
            }
            
            // Show/hide back to top button
            const backToTop = document.getElementById('back-to-top');
            if (backToTop) {
                if (currentScroll > 500) {
                    backToTop.classList.remove('hidden');
                } else {
                    backToTop.classList.add('hidden');
                }
            }
            
            lastScroll = currentScroll;
        });
        
        // Back to Top
        const backToTopButton = document.getElementById('back-to-top');
        if (backToTopButton) {
            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                    }
                }
            });
        });
        
        // Form validation example (can be expanded)
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('border-red-500');
                        isValid = false;
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });
        });
        
        // Add loading state to buttons
        document.querySelectorAll('button[type="submit"]').forEach(button => {
            button.addEventListener('click', function() {
                if (this.form && this.form.checkValidity()) {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
                    this.disabled = true;
                }
            });
        });
        
        // Dark mode toggle (if needed)
        const darkModeToggle = document.createElement('button');
        darkModeToggle.id = 'dark-mode-toggle';
        darkModeToggle.className = 'fixed bottom-20 right-8 w-12 h-12 bg-gray-800 text-white rounded-full shadow-lg z-40 hover:shadow-xl transition-shadow';
        darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        document.body.appendChild(darkModeToggle);
        
        darkModeToggle.addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');
            const icon = this.querySelector('i');
            if (document.documentElement.classList.contains('dark')) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        });
        
        // Page load animation
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
            
            // Animate elements with data-animate attribute
            document.querySelectorAll('[data-animate]').forEach(el => {
                el.classList.add('animate-' + el.getAttribute('data-animate'));
            });
        });
        
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);
        
        // Observe elements with data-observe attribute
        document.querySelectorAll('[data-observe]').forEach(el => {
            observer.observe(el);
        });
    </script>
    
    {{-- Floating WhatsApp Button - Left Side --}}
    <a href="https://wa.me/923329911276?text=Hi, I'm interested in your web development services. Let's discuss!" 
       target="_blank"
       class="fixed bottom-6 left-6 z-50 w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full shadow-2xl hover:shadow-green-500/50 flex items-center justify-center text-white text-3xl hover:scale-110 transition-all duration-300 animate-bounce"
       aria-label="Contact via WhatsApp">
        <i class="fab fa-whatsapp" aria-hidden="true"></i>
        <span class="absolute -top-2 -right-2 w-4 h-4 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
    </a>

    <style>
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        .animate-bounce {
            animation: bounce 2s infinite;
        }
    </style>
</body>
</html>