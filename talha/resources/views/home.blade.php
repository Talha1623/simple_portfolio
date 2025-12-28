@extends('layouts.app')

@section('content')
{{-- Hero Section with Dynamic Data --}}
<section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white min-h-screen flex items-center">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-br from-blue-600/20 to-purple-600/20 rounded-full blur-3xl"></div>
    </div>
    
    <!-- Floating Code Elements -->
    <div class="absolute top-20 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">&lt;/&gt;</div>
    <div class="absolute top-40 right-20 text-6xl opacity-5 animate-float" style="animation-delay: 1s;">{ }</div>
    <div class="absolute bottom-40 left-1/4 text-5xl opacity-10 animate-float" style="animation-delay: 2s;">&lt;div&gt;</div>
    <div class="absolute bottom-20 right-1/3 text-4xl opacity-5 animate-float" style="animation-delay: 3s;">.css</div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            {{-- Left Content --}}
            <div class="text-center lg:text-left animate-fade-in-up" data-animate="fade-in-up">
                {{-- Availability Badge --}}
                <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full mb-8">
                    <span class="w-2 h-2 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full mr-2 animate-pulse"></span>
                    <span class="text-sm font-medium bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                        Available for projects
                    </span>
                </div>
                
                {{-- Main Heading --}}
                <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-6 leading-tight">
                    Crafting Digital
                    <span class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">
                        Experiences
                    </span>
                    That Deliver Results
                </h1>
                
                {{-- Subheading --}}
                <p class="text-xl md:text-2xl text-gray-300 mb-8 leading-relaxed max-w-2xl">
                    I transform ideas into powerful web solutions using 
                    <span class="font-semibold text-blue-300">Laravel</span>, 
                    <span class="font-semibold text-purple-300">PHP</span>, and modern technologies. 
                    Let's build something amazing together.
                </p>
                
                {{-- CTA Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 mb-12">
                    <a href="{{ route('portfolio') }}" 
                       class="group relative px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl font-semibold text-center overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-blue-500/30 transform hover:-translate-y-1">
                        <span class="relative z-10 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            View My Work
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>
                    
                    <a href="#contact" 
                       class="group px-8 py-4 bg-white/5 backdrop-blur-sm border-2 border-white/20 rounded-xl font-semibold text-center transition-all duration-300 hover:bg-white/10 hover:border-white/40 hover:shadow-lg transform hover:-translate-y-1">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 group-hover:rotate-45 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            Let's Discuss Your Project
                        </span>
                    </a>
                </div>
                
                {{-- Stats --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-400 mb-1">{{ $stats['projects_count'] ?? '50+' }}</div>
                        <div class="text-sm text-gray-400">Projects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-purple-400 mb-1">{{ $stats['clients_count'] ?? '30+' }}</div>
                        <div class="text-sm text-gray-400">Clients</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-400 mb-1">{{ $stats['experience_years'] ?? '5+' }}</div>
                        <div class="text-sm text-gray-400">Years</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-yellow-400 mb-1">{{ $stats['satisfaction_rate'] ?? '100%' }}</div>
                        <div class="text-sm text-gray-400">Satisfaction</div>
                    </div>
                </div>
            </div>
            
            {{-- Right: Contact Form --}}
            <div class="animate-fade-in-up" data-animate="fade-in-up" style="animation-delay: 0.2s;">
                <div id="contact" class="bg-gradient-to-br from-gray-800/50 to-gray-900/50 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl p-6 md:p-8">
                    <h2 class="text-2xl md:text-3xl font-bold mb-6 text-center bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                        Start Your Project
                    </h2>
                    
                    {{-- Success Message --}}
                    @if(session('success'))
                    <div class="mb-6 p-4 bg-gradient-to-r from-green-500/20 to-emerald-500/20 backdrop-blur-sm border border-green-500/30 rounded-xl text-green-300">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                    @endif
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        {{-- Name & Email --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                                    Your Name <span class="text-red-400">*</span>
                                </label>
                                <input type="text" 
                                       id="name"
                                       name="name" 
                                       required
                                       placeholder="John Doe"
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-400 transition-all duration-300">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                    Email Address <span class="text-red-400">*</span>
                                </label>
                                <input type="email" 
                                       id="email"
                                       name="email" 
                                       required
                                       placeholder="john@example.com"
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-400 transition-all duration-300">
                            </div>
                        </div>
                        
                        {{-- Project Type --}}
                        <div>
                            <label for="project_type" class="block text-sm font-medium text-gray-300 mb-2">
                                Project Type
                            </label>
                            <select id="project_type"
                                    name="project_type"
                                    class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white transition-all duration-300">
                                <option value="" class="bg-gray-800">Select project type</option>
                                <option value="web-design" class="bg-gray-800">Web Design</option>
                                <option value="web-development" class="bg-gray-800">Web Development</option>
                                <option value="ecommerce" class="bg-gray-800">E-commerce</option>
                                <option value="laravel" class="bg-gray-800">Laravel Application</option>
                                <option value="wordpress" class="bg-gray-800">WordPress</option>
                                <option value="other" class="bg-gray-800">Other</option>
                            </select>
                        </div>
                        
                        {{-- Message --}}
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-300 mb-2">
                                Project Details <span class="text-red-400">*</span>
                            </label>
                            <textarea id="message" 
                                      name="message" 
                                      required
                                      rows="4"
                                      placeholder="Tell me about your project, timeline, and budget..."
                                      class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-400 resize-none transition-all duration-300"></textarea>
                        </div>
                        
                        {{-- Submit Button --}}
                        <button type="submit" 
                                class="w-full group relative px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg font-semibold text-white overflow-hidden transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-0.5">
                            <span class="relative z-10 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Send Message
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </form>
                    
                    {{-- Response Time --}}
                    <p class="mt-6 text-center text-sm text-gray-400">
                        <i class="fas fa-clock mr-1"></i> Response time: Usually within 24 hours
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Scroll Indicator --}}
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#services" class="text-white/50 hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </a>
    </div>
</section>

{{-- Services Section --}}
<section id="services" class="py-20 bg-white dark:bg-gray-900" itemscope itemtype="https://schema.org/Service">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-900/30 dark:to-purple-900/30 text-blue-600 dark:text-blue-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-code mr-2" aria-hidden="true"></i> My Expertise
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                <span itemprop="name">Services I Provide</span> - Professional Web Design & Development Services
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto" itemprop="description">
                Comprehensive web solutions from design to deployment, tailored to your business needs. Expert web design, Laravel development, PHP development, WordPress development, and custom web application services for businesses worldwide.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" itemscope itemtype="https://schema.org/ItemList">
            @php
                $services = [
                    (object)[
                        'icon_class' => 'fas fa-palette',
                        'icon_color' => 'text-blue-600 dark:text-blue-400',
                        'title' => 'Web Design',
                        'description' => 'Professional responsive web design services that create beautiful, modern, and user-friendly websites. Expert UI/UX design solutions that engage your audience, improve user experience, and convert visitors into customers. Mobile-first responsive web design for all devices.',
                        'features' => json_encode(['Responsive Web Design', 'UI/UX Design', 'Mobile-First Design', 'Brand Identity', 'Wireframing & Prototyping', 'User Experience Optimization']),
                        'color_gradient' => 'from-blue-500 to-cyan-500',
                        'keywords' => 'web design, responsive web design, UI/UX design, modern website design, professional web design services, mobile responsive design, user interface design'
                    ],
                    (object)[
                        'icon_class' => 'fas fa-laptop-code',
                        'icon_color' => 'text-purple-600 dark:text-purple-400',
                        'title' => 'Web Development',
                        'description' => 'Expert custom web application development services using modern frameworks and technologies. Build fast, secure, scalable, and high-performance websites and web applications. Full-stack web development with frontend and backend expertise for complete solutions.',
                        'features' => json_encode(['Custom Web Applications', 'Frontend Development', 'Backend Development', 'Full-Stack Development', 'API Integration', 'Performance Optimization', 'Secure Web Development']),
                        'color_gradient' => 'from-purple-500 to-pink-500',
                        'keywords' => 'web development, custom web applications, full stack development, modern web development, web app development, website development services, professional web developer'
                    ],
                    (object)[
                        'icon_class' => 'fab fa-php',
                        'icon_color' => 'text-indigo-600 dark:text-indigo-400',
                        'title' => 'PHP Development',
                        'description' => 'Expert PHP development services for building robust, secure, and high-performance backend solutions. Custom PHP application development tailored to your business needs. Professional PHP programmer delivering scalable database-driven web applications with modern PHP frameworks.',
                        'features' => json_encode(['Custom PHP Applications', 'PHP Backend Development', 'RESTful API Development', 'Database Design & Optimization', 'PHP Security Best Practices', 'Object-Oriented PHP', 'PHP Framework Integration']),
                        'color_gradient' => 'from-indigo-500 to-blue-500',
                        'keywords' => 'PHP development, PHP programmer, custom PHP development, PHP web development, PHP backend development, PHP application development, professional PHP developer'
                    ],
                    (object)[
                        'icon_class' => 'fab fa-laravel',
                        'icon_color' => 'text-red-600 dark:text-red-400',
                        'title' => 'Laravel Development',
                        'description' => 'Professional Laravel framework application development services. Expert Laravel developer creating scalable, maintainable, and feature-rich web applications. Custom Laravel CMS, e-commerce solutions, and API development using the latest Laravel best practices.',
                        'features' => json_encode(['Laravel Application Development', 'Custom Laravel CMS', 'Laravel E-commerce Solutions', 'RESTful API Development', 'Laravel System Architecture', 'Database Migrations', 'Laravel Security & Performance']),
                        'color_gradient' => 'from-red-500 to-orange-500',
                        'keywords' => 'Laravel development, Laravel developer, Laravel application development, Laravel CMS, Laravel e-commerce, Laravel framework, Laravel web development, hire Laravel developer'
                    ],
                    (object)[
                        'icon_class' => 'fas fa-cash-register',
                        'icon_color' => 'text-green-600 dark:text-green-400',
                        'title' => 'POS System',
                        'description' => 'Custom Point of Sale (POS) software development for retail businesses. Complete inventory management solutions with sales tracking, payment integration, and comprehensive reporting. Professional POS system development services to streamline your retail operations.',
                        'features' => json_encode(['Custom POS Software', 'Inventory Management System', 'Sales Tracking & Analytics', 'Payment Gateway Integration', 'Barcode Scanning', 'Receipt Generation', 'Sales Reports & Analytics']),
                        'color_gradient' => 'from-green-500 to-teal-500',
                        'keywords' => 'POS system, point of sale system, POS software, retail POS system, inventory management system, POS software development, custom POS solution'
                    ],
                    (object)[
                        'icon_class' => 'fab fa-wordpress',
                        'icon_color' => 'text-cyan-600 dark:text-cyan-400',
                        'title' => 'WordPress Development',
                        'description' => 'Expert WordPress development services including custom WordPress websites, theme development, and plugin creation. Professional WordPress developer for blogs, business websites, and e-commerce stores. WordPress SEO optimization and performance tuning services.',
                        'features' => json_encode(['Custom WordPress Themes', 'WordPress Plugin Development', 'WooCommerce E-commerce Setup', 'WordPress SEO Optimization', 'WordPress Performance Tuning', 'WordPress Security', 'WordPress Customization']),
                        'color_gradient' => 'from-cyan-500 to-blue-500',
                        'keywords' => 'WordPress development, WordPress developer, custom WordPress themes, WordPress plugin development, WordPress e-commerce, WordPress website development, WordPress customization, hire WordPress developer'
                    ],
                ];
            @endphp
            @foreach($services as $index => $service)
            <article class="group relative bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden"
                     data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;"
                     itemscope itemtype="https://schema.org/Service">
                {{-- Gradient Background --}}
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br {{ $service->color_gradient ?? 'from-blue-500 to-cyan-500' }} opacity-10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-700"></div>
                
                <div class="relative z-10">
                    {{-- Icon --}}
                    <div class="mb-6">
                        <i class="{{ $service->icon_class ?? 'fas fa-code' }} {{ $service->icon_color ?? 'text-blue-600 dark:text-blue-400' }} text-5xl" aria-hidden="true"></i>
                    </div>
                    
                    {{-- Title --}}
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4" itemprop="name">{{ $service->title }}</h3>
                    
                    {{-- Description --}}
                    <p class="text-gray-600 dark:text-gray-400 mb-6" itemprop="description">{{ $service->description }}</p>
                    
                    {{-- Features --}}
                    @if($service->features && count(json_decode($service->features, true)) > 0)
                    <ul class="space-y-3 mb-8" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                        @foreach(json_decode($service->features, true) as $feature)
                        <li class="flex items-center text-gray-700 dark:text-gray-300">
                            <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span itemprop="itemOffered">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                    
                    {{-- CTA --}}
                    <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('contact') }}?service={{ urlencode($service->title) }}" 
                           itemprop="url"
                           class="inline-flex items-center text-blue-600 dark:text-blue-400 font-semibold hover:text-blue-700 dark:hover:text-blue-300 transition-colors group/cta"
                           aria-label="Get started with {{ $service->title }} service">
                            Get Started
                            <svg class="w-5 h-5 ml-2 group-hover/cta:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        {{-- JSON-LD Structured Data for SEO --}}
        @php
        $schemaServices = [];
        foreach ($services as $index => $service) {
            $schemaServices[] = [
                "@type" => "Offer",
                "itemOffered" => [
                    "@type" => "Service",
                    "name" => $service->title,
                    "description" => $service->description,
                    "serviceType" => $service->title
                ]
            ];
        }
        $schemaData = [
            "@context" => "https://schema.org",
            "@type" => "Service",
            "serviceType" => "Web Design and Development Services",
            "provider" => [
                "@type" => "Person",
                "name" => "Professional Web Designer & Developer",
                "jobTitle" => "Web Designer & Developer"
            ],
            "description" => "Comprehensive web solutions from design to deployment, tailored to your business needs. Expert web design, Laravel development, PHP development, WordPress development, and custom web application services.",
            "areaServed" => "Worldwide",
            "hasOfferCatalog" => [
                "@type" => "OfferCatalog",
                "name" => "Web Development Services",
                "itemListElement" => $schemaServices
            ]
        ];
        @endphp
        <script type="application/ld+json">
        {!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </div>
</section>

{{-- Technology Stack --}}
<section class="py-20 bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-cyan-100 to-blue-100 dark:from-cyan-900/30 dark:to-blue-900/30 text-cyan-600 dark:text-cyan-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-cogs mr-2"></i> Technology Stack
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Tools & Technologies
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                Modern tools and frameworks I use to build exceptional digital products
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @php
                $skills = [
                    (object)['name' => 'Laravel', 'icon_class' => 'fab fa-laravel', 'icon_color' => 'text-red-600 dark:text-red-400', 'color_class' => 'from-red-500 to-orange-500'],
                    (object)['name' => 'PHP', 'icon_class' => 'fab fa-php', 'icon_color' => 'text-indigo-600 dark:text-indigo-400', 'color_class' => 'from-indigo-500 to-blue-500'],
                    (object)['name' => 'WordPress', 'icon_class' => 'fab fa-wordpress', 'icon_color' => 'text-cyan-600 dark:text-cyan-400', 'color_class' => 'from-cyan-500 to-blue-500'],
                    (object)['name' => 'JavaScript', 'icon_class' => 'fab fa-js', 'icon_color' => 'text-yellow-500 dark:text-yellow-400', 'color_class' => 'from-yellow-500 to-orange-500'],
                    (object)['name' => 'Vue.js', 'icon_class' => 'fab fa-vuejs', 'icon_color' => 'text-green-500 dark:text-green-400', 'color_class' => 'from-green-500 to-teal-500'],
                    (object)['name' => 'React', 'icon_class' => 'fab fa-react', 'icon_color' => 'text-blue-500 dark:text-blue-400', 'color_class' => 'from-blue-500 to-cyan-500'],
                    (object)['name' => 'Tailwind CSS', 'icon_class' => 'fab fa-css3-alt', 'icon_color' => 'text-cyan-600 dark:text-cyan-400', 'color_class' => 'from-cyan-500 to-blue-500'],
                    (object)['name' => 'MySQL', 'icon_class' => 'fas fa-database', 'icon_color' => 'text-blue-600 dark:text-blue-400', 'color_class' => 'from-blue-500 to-indigo-500'],
                    (object)['name' => 'Git', 'icon_class' => 'fab fa-git-alt', 'icon_color' => 'text-gray-700 dark:text-gray-300', 'color_class' => 'from-gray-500 to-gray-600'],
                    (object)['name' => 'Docker', 'icon_class' => 'fab fa-docker', 'icon_color' => 'text-blue-600 dark:text-blue-400', 'color_class' => 'from-blue-500 to-cyan-500'],
                    (object)['name' => 'AWS', 'icon_class' => 'fab fa-aws', 'icon_color' => 'text-orange-600 dark:text-orange-400', 'color_class' => 'from-orange-500 to-yellow-500'],
                    (object)['name' => 'API', 'icon_class' => 'fas fa-plug', 'icon_color' => 'text-purple-600 dark:text-purple-400', 'color_class' => 'from-purple-500 to-pink-500'],
                ];
            @endphp
            @foreach($skills as $index => $skill)
            <div class="group relative bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
                 data-animate="fade-in-up" style="animation-delay: {{ $index * 0.05 }}s;">
                <div class="absolute inset-0 bg-gradient-to-br {{ $skill->color_class ?? 'from-blue-500 to-blue-600' }} opacity-0 group-hover:opacity-5 rounded-xl transition-opacity duration-300"></div>
                <div class="relative">
                    {{-- Icon --}}
                    <div class="mb-4 text-center flex items-center justify-center">
                        @if($skill->name === 'Laravel')
                            <svg class="w-12 h-12" viewBox="0 0 438 104" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.2036 -3H0V102.197H49.5189V86.7187H17.2036V-3Z" fill="#FF2D20"/>
                                <path d="M110.256 41.6337C108.061 38.1275 104.945 35.3731 100.905 33.3681C96.8667 31.3647 92.8016 30.3618 88.7131 30.3618C83.4247 30.3618 78.5885 31.3389 74.201 33.2923C69.8111 35.2456 66.0474 37.928 62.9059 41.3333C59.7643 44.7401 57.3198 48.6726 55.5754 53.1293C53.8287 57.589 52.9572 62.274 52.9572 67.1813C52.9572 72.1925 53.8287 76.8995 55.5754 81.3069C57.3191 85.7173 59.7636 89.6241 62.9059 93.0293C66.0474 96.4361 69.8119 99.1155 74.201 101.069C78.5885 103.022 83.4247 103.999 88.7131 103.999C92.8016 103.999 96.8667 102.997 100.905 100.994C104.945 98.9911 108.061 96.2359 110.256 92.7282V102.195H126.563V32.1642H110.256V41.6337ZM108.76 75.7472C107.762 78.4531 106.366 80.8078 104.572 82.8112C102.776 84.8161 100.606 86.4183 98.0637 87.6206C95.5202 88.823 92.7004 89.4238 89.6103 89.4238C86.5178 89.4238 83.7252 88.823 81.2324 87.6206C78.7388 86.4183 76.5949 84.8161 74.7998 82.8112C73.004 80.8078 71.6319 78.4531 70.6856 75.7472C69.7356 73.0421 69.2644 70.1868 69.2644 67.1821C69.2644 64.1758 69.7356 61.3205 70.6856 58.6154C71.6319 55.9102 73.004 53.5571 74.7998 51.5522C76.5949 49.5495 78.738 47.9451 81.2324 46.7427C83.7252 45.5404 86.5178 44.9396 89.6103 44.9396C92.7012 44.9396 95.5202 45.5404 98.0637 46.7427C100.606 47.9451 102.776 49.5487 104.572 51.5522C106.367 53.5571 107.762 55.9102 108.76 58.6154C109.756 61.3205 110.256 64.1758 110.256 67.1821C110.256 70.1868 109.756 73.0421 108.76 75.7472Z" fill="#FF2D20"/>
                                <path d="M242.805 41.6337C240.611 38.1275 237.494 35.3731 233.455 33.3681C229.416 31.3647 225.351 30.3618 221.262 30.3618C215.974 30.3618 211.138 31.3389 206.75 33.2923C202.36 35.2456 198.597 37.928 195.455 41.3333C192.314 44.7401 189.869 48.6726 188.125 53.1293C186.378 57.589 185.507 62.274 185.507 67.1813C185.507 72.1925 186.378 76.8995 188.125 81.3069C189.868 85.7173 192.313 89.6241 195.455 93.0293C198.597 96.4361 202.361 99.1155 206.75 101.069C211.138 103.022 215.974 103.999 221.262 103.999C225.351 103.999 229.416 102.997 233.455 100.994C237.494 98.9911 240.611 96.2359 242.805 92.7282V102.195H259.112V32.1642H242.805V41.6337ZM241.31 75.7472C240.312 78.4531 238.916 80.8078 237.122 82.8112C235.326 84.8161 233.156 86.4183 230.614 87.6206C228.07 88.823 225.251 89.4238 222.16 89.4238C219.068 89.4238 216.275 88.823 213.782 87.6206C211.289 86.4183 209.145 84.8161 207.35 82.8112C205.554 80.8078 204.182 78.4531 203.236 75.7472C202.286 73.0421 201.814 70.1868 201.814 67.1821C201.814 64.1758 202.286 61.3205 203.236 58.6154C204.182 55.9102 205.554 53.5571 207.35 51.5522C209.145 49.5495 211.288 47.9451 213.782 46.7427C216.275 45.5404 219.068 44.9396 222.16 44.9396C225.251 44.9396 228.07 45.5404 230.614 46.7427C233.156 47.9451 235.326 49.5487 237.122 51.5522C238.917 53.5571 240.312 55.9102 241.31 58.6154C242.306 61.3205 242.806 64.1758 242.806 67.1821C242.805 70.1868 242.305 73.0421 241.31 75.7472Z" fill="#FF2D20"/>
                                <path d="M438 -3H421.694V102.197H438V-3Z" fill="#FF2D20"/>
                                <path d="M139.43 102.197H155.735V48.2834H183.712V32.1665H139.43V102.197Z" fill="#FF2D20"/>
                                <path d="M324.49 32.1665L303.995 85.794L283.498 32.1665H266.983L293.748 102.197H314.242L341.006 32.1665H324.49Z" fill="#FF2D20"/>
                                <path d="M376.571 30.3656C356.603 30.3656 340.797 46.8497 340.797 67.1828C340.797 89.6597 356.094 104 378.661 104C391.29 104 399.354 99.1488 409.206 88.5848L398.189 80.0226C398.183 80.031 389.874 90.9895 377.468 90.9895C363.048 90.9895 356.977 79.3111 356.977 73.269H411.075C413.917 50.1328 398.775 30.3656 376.571 30.3656ZM357.02 61.0967C357.145 59.7487 359.023 43.3761 376.442 43.3761C393.861 43.3761 395.978 59.7464 396.099 61.0967H357.02Z" fill="#FF2D20"/>
                            </svg>
                        @elseif($skill->name === 'PHP')
                            <svg class="w-12 h-12" viewBox="0 0 24 24" fill="#777BB4" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                                <path d="M8.5 7.5h1.5v9H8.5zm3 0h1.5v9h-1.5z"/>
                                <path d="M5.5 9.5c-.8 0-1.5.7-1.5 1.5v2c0 .8.7 1.5 1.5 1.5h.5v-1h-.5v-2h.5v-1h-.5zm3 0c-.8 0-1.5.7-1.5 1.5v2c0 .8.7 1.5 1.5 1.5h.5v-1h-.5v-2h.5v-1h-.5zm3 0c-.8 0-1.5.7-1.5 1.5v2c0 .8.7 1.5 1.5 1.5h.5v-1h-.5v-2h.5v-1h-.5zm3 0c-.8 0-1.5.7-1.5 1.5v2c0 .8.7 1.5 1.5 1.5h.5v-1h-.5v-2h.5v-1h-.5z" fill="#777BB4"/>
                            </svg>
                        @else
                            <i class="{{ $skill->icon_class ?? 'fas fa-code' }} {{ $skill->icon_color ?? 'text-blue-600 dark:text-blue-400' }} text-5xl"></i>
                        @endif
                    </div>
                    
                    {{-- Name --}}
                    <div class="text-center">
                        <div class="font-bold text-gray-900 dark:text-white">{{ $skill->name }}</div>
                        <div class="h-1 w-12 bg-gradient-to-r {{ $skill->color_class ?? 'from-blue-500 to-blue-600' }} rounded-full mx-auto mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Process Section --}}
<section id="process" class="py-20 bg-white dark:bg-gray-900" itemscope itemtype="https://schema.org/HowTo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 text-purple-600 dark:text-purple-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-project-diagram mr-2" aria-hidden="true"></i> Work Process
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4" itemprop="name">
                How I Work - Professional Web Development Process
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto" itemprop="description">
                My proven web development process ensures quality, efficiency, and successful project delivery. From initial consultation to launch and support, I follow a structured approach that delivers exceptional results for every web design and development project.
            </p>
        </div>
        
        <div class="relative">
            {{-- Timeline Line --}}
            <div class="hidden md:block absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-gradient-to-b from-blue-500 via-purple-500 to-pink-500"></div>
            
            @php
                $processes = [
                    (object)[
                        'icon_class' => 'fas fa-search',
                        'icon_color' => 'text-blue-600 dark:text-blue-400',
                        'title' => 'Discovery & Consultation',
                        'description' => 'I start by understanding your business objectives, target audience, and specific project requirements. Through detailed consultation sessions, I analyze your needs, competitor landscape, and market opportunities to create a comprehensive web development strategy tailored to your goals.',
                        'features' => json_encode([
                            'Business Requirements Analysis',
                            'Target Audience Research',
                            'Competitor Analysis & Market Research',
                            'Technical Feasibility Study',
                            'Project Scope & Timeline Planning',
                            'Budget Estimation & Proposal'
                        ]),
                        'step_name' => 'Discovery Phase',
                        'duration' => '1-2 Weeks'
                    ],
                    (object)[
                        'icon_class' => 'fas fa-pencil-ruler',
                        'icon_color' => 'text-purple-600 dark:text-purple-400',
                        'title' => 'Design & Prototyping',
                        'description' => 'I create detailed wireframes, interactive mockups, and high-fidelity prototypes that visualize your final product. Using modern UI/UX design principles, I design user-friendly interfaces that enhance user experience and drive conversions. All designs are responsive and optimized for all devices.',
                        'features' => json_encode([
                            'User Experience (UX) Design',
                            'User Interface (UI) Design',
                            'Wireframing & Information Architecture',
                            'Interactive Prototyping',
                            'Responsive Design for Mobile & Desktop',
                            'Design Reviews & Client Feedback Integration'
                        ]),
                        'step_name' => 'Design Phase',
                        'duration' => '2-3 Weeks'
                    ],
                    (object)[
                        'icon_class' => 'fas fa-code',
                        'icon_color' => 'text-green-600 dark:text-green-400',
                        'title' => 'Development & Coding',
                        'description' => 'Using modern web development technologies like Laravel, PHP, JavaScript, and responsive CSS frameworks, I build your website or web application following industry best practices. I implement clean, maintainable code with security best practices, performance optimization, and cross-browser compatibility.',
                        'features' => json_encode([
                            'Frontend Development (HTML, CSS, JavaScript)',
                            'Backend Development (Laravel, PHP)',
                            'Database Design & Development',
                            'API Development & Integration',
                            'Security Implementation & Best Practices',
                            'Performance Optimization & Code Quality',
                            'Responsive Web Development',
                            'Cross-Browser Testing'
                        ]),
                        'step_name' => 'Development Phase',
                        'duration' => '4-8 Weeks'
                    ],
                    (object)[
                        'icon_class' => 'fas fa-rocket',
                        'icon_color' => 'text-orange-600 dark:text-orange-400',
                        'title' => 'Launch & Ongoing Support',
                        'description' => 'I deploy your project to production with thorough testing and quality assurance. After launch, I provide comprehensive training, documentation, and ongoing maintenance support. I ensure your website continues to perform optimally with regular updates, security patches, and feature enhancements.',
                        'features' => json_encode([
                            'Quality Assurance & Testing',
                            'Website Deployment & Hosting Setup',
                            'Domain Configuration & SSL Setup',
                            'User Training & Documentation',
                            'Performance Monitoring & Optimization',
                            'Security Updates & Maintenance',
                            'Bug Fixes & Technical Support',
                            'Future Enhancements & Updates'
                        ]),
                        'step_name' => 'Launch & Support Phase',
                        'duration' => 'Ongoing'
                    ],
                ];
            @endphp
            
            <div class="space-y-12 md:space-y-0">
                @foreach($processes as $index => $process)
                <div class="relative flex flex-col md:flex-row items-center {{ $index % 2 === 0 ? 'md:flex-row-reverse' : '' }}"
                     data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;"
                     itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                    {{-- Content --}}
                    <div class="md:w-1/2 {{ $index % 2 === 0 ? 'md:pr-12' : 'md:pl-12' }}">
                        <article class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300 group/card">
                            {{-- Step Number --}}
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 text-white text-2xl font-bold mb-6 group-hover/card:scale-110 transition-transform duration-300">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                            
                            {{-- Title & Description --}}
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center" itemprop="name">
                                <i class="{{ $process->icon_class ?? 'fas fa-check-circle' }} {{ $process->icon_color ?? 'text-blue-600' }} text-3xl mr-3" aria-hidden="true"></i>
                                {{ $process->title }}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-6" itemprop="text">
                                {{ $process->description }}
                            </p>
                            
                            {{-- Duration Badge --}}
                            @if(isset($process->duration))
                            <div class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full text-sm font-medium mb-6">
                                <i class="fas fa-clock mr-2 text-xs" aria-hidden="true"></i>
                                Duration: {{ $process->duration }}
                            </div>
                            @endif
                            
                            {{-- Features List --}}
                            @if(isset($process->features) && count(json_decode($process->features, true)) > 0)
                            <div class="mt-6">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 uppercase tracking-wide">What's Included:</h4>
                                <ul class="space-y-2">
                                    @foreach(json_decode($process->features, true) as $feature)
                                    <li class="flex items-start text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1 flex-shrink-0" aria-hidden="true"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </article>
                    </div>
                    
                    {{-- Timeline Dot --}}
                    <div class="absolute left-1/2 transform -translate-x-1/2 w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 border-4 border-white dark:border-gray-900 z-10 group-hover:scale-125 transition-transform duration-300"></div>
                    
                    {{-- Empty Space --}}
                    <div class="md:w-1/2 {{ $index % 2 === 0 ? 'md:pl-12' : 'md:pr-12' }}"></div>
                </div>
                @endforeach
            </div>
        </div>
        
        {{-- Process Summary CTA --}}
        <div class="mt-16 text-center" data-animate="fade-in-up">
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 rounded-2xl p-8 md:p-12">
                <h3 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4">
                    Ready to Start Your Web Development Project?
                </h3>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto">
                    Let's discuss your project requirements and I'll guide you through my proven web development process. Get a free consultation and project estimate today.
                </p>
                <a href="{{ route('contact') }}" 
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:shadow-xl hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1"
                   aria-label="Get started with web development project">
                    <i class="fas fa-paper-plane mr-2" aria-hidden="true"></i>
                    Start Your Project Now
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Featured Projects --}}
<section id="portfolio" class="py-20 bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white" itemscope itemtype="https://schema.org/ItemList">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-star mr-2" aria-hidden="true"></i> Featured Work
            </span>
            <h2 class="text-4xl md:text-5xl font-bold mb-4" itemprop="name">
                Selected Projects - Web Development Portfolio
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto" itemprop="description">
                Explore my portfolio of successful web development projects including e-commerce platforms, business websites, SaaS applications, and custom web solutions. Each project showcases my expertise in Laravel, PHP, WordPress, and modern web technologies.
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            @php
                $featuredProjects = [
                    (object)[
                        'icon_class' => 'fas fa-shopping-cart',
                        'title' => 'E-Commerce Platform',
                        'short_description' => 'Complete e-commerce solution with secure payment gateway integration, inventory management system, and order processing. Built with Laravel framework for scalability and performance. Features include shopping cart, product management, customer dashboard, and admin panel.',
                        'full_description' => 'A comprehensive e-commerce platform developed using Laravel and Vue.js. The solution includes secure payment integration with Stripe, real-time inventory management, order tracking, customer accounts, and a powerful admin dashboard. Optimized for performance with fast loading times and mobile-responsive design.',
                        'technologies' => json_encode(['Laravel Framework', 'Vue.js Frontend', 'MySQL Database', 'Stripe Payment Gateway', 'RESTful API', 'AWS Hosting']),
                        'color_gradient' => 'from-blue-500 to-cyan-500',
                        'is_featured' => true,
                        'slug' => 'ecommerce-platform',
                        'category' => 'E-Commerce Development',
                        'key_features' => json_encode(['Secure Payment Processing', 'Inventory Management', 'Order Tracking System', 'Customer Dashboard', 'Admin Panel', 'Mobile Responsive'])
                    ],
                    (object)[
                        'icon_class' => 'fas fa-briefcase',
                        'title' => 'Business Portfolio Website',
                        'short_description' => 'Modern, responsive business portfolio website with custom WordPress theme development. Features include SEO optimization, custom CMS, blog functionality, and contact forms. Designed for optimal user experience and search engine visibility.',
                        'full_description' => 'A professional business portfolio website built with WordPress and custom PHP development. The project includes custom theme design, SEO optimization for better search rankings, responsive layout for all devices, custom post types, and integrated contact forms. The website showcases business services and portfolio with modern design and fast performance.',
                        'technologies' => json_encode(['WordPress CMS', 'Custom PHP Development', 'Custom WordPress Theme', 'SEO Optimization', 'Responsive Design', 'Contact Form Integration']),
                        'color_gradient' => 'from-purple-500 to-pink-500',
                        'is_featured' => true,
                        'slug' => 'business-portfolio',
                        'category' => 'WordPress Development',
                        'key_features' => json_encode(['Custom WordPress Theme', 'SEO Optimized', 'Mobile Responsive', 'Fast Loading Speed', 'Easy Content Management', 'Contact Forms'])
                    ],
                    (object)[
                        'icon_class' => 'fas fa-cloud',
                        'title' => 'SaaS Application',
                        'short_description' => 'Cloud-based Software as a Service (SaaS) application with user authentication, subscription management, and scalable architecture. Built with Laravel backend and React frontend for optimal performance and user experience.',
                        'full_description' => 'A scalable SaaS application developed using Laravel for backend API and React for frontend. The application includes user registration and authentication, subscription management system, role-based access control, data analytics dashboard, and AWS cloud hosting. The solution is designed to handle thousands of concurrent users with high performance.',
                        'technologies' => json_encode(['Laravel Backend', 'React Frontend', 'RESTful API Development', 'AWS Cloud Services', 'MySQL Database', 'JWT Authentication']),
                        'color_gradient' => 'from-green-500 to-teal-500',
                        'is_featured' => false,
                        'slug' => 'saas-application',
                        'category' => 'SaaS Development',
                        'key_features' => json_encode(['User Authentication', 'Subscription Management', 'Scalable Architecture', 'Cloud Hosting', 'API Integration', 'Data Analytics'])
                    ],
                    (object)[
                        'icon_class' => 'fas fa-blog',
                        'title' => 'Custom Blog Platform',
                        'short_description' => 'Custom content management system for blogging with advanced features including categories, tags, comments system, and admin panel. Built with Laravel framework for content creators and bloggers.',
                        'full_description' => 'A feature-rich blog platform developed with Laravel framework. The system includes custom admin panel for content management, article categorization and tagging, comment system with moderation, user roles and permissions, SEO-friendly URLs, and social media integration. Designed for content creators who need full control over their blogging platform.',
                        'technologies' => json_encode(['Laravel Framework', 'MySQL Database', 'Custom Admin Panel', 'Rich Text Editor', 'Comment System', 'SEO Optimization']),
                        'color_gradient' => 'from-pink-500 to-red-500',
                        'is_featured' => false,
                        'slug' => 'blog-platform',
                        'category' => 'CMS Development',
                        'key_features' => json_encode(['Custom Admin Panel', 'Category Management', 'Comment System', 'SEO Friendly', 'Rich Text Editor', 'User Roles'])
                    ],
                ];
            @endphp
            @foreach($featuredProjects as $index => $project)
            <article class="group relative bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:-translate-y-2"
                     data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;"
                     itemscope itemtype="https://schema.org/CreativeWork">
                {{-- Gradient Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-br {{ $project->color_gradient ?? 'from-blue-500 to-cyan-500' }} opacity-0 group-hover:opacity-10 transition-opacity duration-500"></div>
                
                <div class="p-8">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-16 h-16 flex items-center justify-center">
                            <i class="{{ $project->icon_class ?? 'fas fa-laptop-code' }} text-5xl text-gray-400 group-hover:text-white transition-colors duration-300" aria-hidden="true"></i>
                        </div>
                        @if($project->is_featured)
                        <span class="px-3 py-1 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-medium">
                            <i class="fas fa-star mr-1" aria-hidden="true"></i> Featured
                        </span>
                        @endif
                    </div>
                    
                    {{-- Category Badge --}}
                    @if(isset($project->category))
                    <div class="mb-4">
                        <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-xs font-medium uppercase tracking-wide">
                            {{ $project->category }}
                        </span>
                    </div>
                    @endif
                    
                    {{-- Title & Description --}}
                    <h3 class="text-2xl font-bold mb-4" itemprop="name">{{ $project->title }}</h3>
                    <p class="text-gray-300 mb-6" itemprop="description">{{ $project->short_description }}</p>
                    
                    {{-- Key Features --}}
                    @if(isset($project->key_features) && count(json_decode($project->key_features, true)) > 0)
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-400 mb-3 uppercase tracking-wide">Key Features:</h4>
                        <ul class="space-y-2">
                            @foreach(json_decode($project->key_features, true) as $feature)
                            <li class="flex items-center text-gray-400 text-sm">
                                <i class="fas fa-check-circle text-green-400 mr-2 text-xs flex-shrink-0" aria-hidden="true"></i>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    {{-- Technologies --}}
                    @if($project->technologies)
                    <div class="mb-8">
                        <h4 class="text-sm font-semibold text-gray-400 mb-3 uppercase tracking-wide">Technologies Used:</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach(json_decode($project->technologies, true) as $tech)
                            <span class="px-3 py-1 bg-white/5 backdrop-blur-sm rounded-full text-sm text-gray-300 border border-white/10">
                                {{ $tech }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    {{-- CTA --}}
                    <a href="{{ route('portfolio') }}" 
                       itemprop="url"
                       class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm rounded-lg font-semibold hover:bg-white/20 transition-all duration-300 group/link"
                       aria-label="View case study for {{ $project->title }}">
                        <span>View Case Study</span>
                        <i class="fas fa-arrow-right ml-2 group-hover/link:translate-x-2 transition-transform" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        
        <div class="text-center mt-12" data-animate="fade-in-up">
            <p class="text-gray-400 mb-6 text-lg">
                Explore more web development projects including Laravel applications, WordPress websites, custom web solutions, and SaaS platforms in my complete portfolio.
            </p>
            <a href="{{ route('portfolio') }}" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl font-semibold hover:shadow-2xl hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 group/portfolio"
               aria-label="View complete web development portfolio">
                <span>View All Projects</span>
                <i class="fas fa-arrow-right ml-3 text-xl group-hover/portfolio:translate-x-2 transition-transform" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section id="testimonials" class="py-20 bg-white dark:bg-gray-900" itemscope itemtype="https://schema.org/Review">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 text-green-600 dark:text-green-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-quote-left mr-2" aria-hidden="true"></i> Client Feedback
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4" itemprop="name">
                What Clients Say - Client Testimonials & Reviews
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto" itemprop="description">
                Read testimonials and reviews from satisfied clients who have worked with me on web design, Laravel development, PHP development, WordPress websites, and custom web application projects. Real feedback from successful collaborations.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $testimonials = [
                    (object)[
                        'client_name' => 'John Doe',
                        'client_role' => 'CEO & Founder',
                        'company' => 'Tech Solutions Inc.',
                        'project_type' => 'E-Commerce Platform',
                        'content' => 'Working with this developer was an exceptional experience. The Laravel e-commerce platform they built for us exceeded all expectations. The website is fast, secure, and user-friendly. The custom features they implemented, including payment gateway integration and inventory management, work flawlessly. Professional communication, timely delivery, and excellent ongoing support. Highly recommended for any web development project!',
                        'rating' => 5,
                        'icon_class' => 'fas fa-user-tie'
                    ],
                    (object)[
                        'client_name' => 'Sarah Johnson',
                        'client_role' => 'Business Owner',
                        'company' => 'Johnson Enterprises',
                        'project_type' => 'WordPress Website',
                        'content' => 'I needed a professional WordPress website for my business, and I couldn\'t be happier with the results. The custom theme design is beautiful and responsive. The developer optimized the site for SEO, and we\'re already seeing better search rankings. The website loads quickly, looks great on all devices, and the admin panel is easy to use. Outstanding work and excellent customer service throughout the entire project.',
                        'rating' => 5,
                        'icon_class' => 'fas fa-user'
                    ],
                    (object)[
                        'client_name' => 'Michael Chen',
                        'client_role' => 'Project Manager',
                        'company' => 'Digital Innovations Agency',
                        'project_type' => 'Custom POS System',
                        'content' => 'We required a custom Point of Sale (POS) system for our retail business, and this developer delivered beyond our expectations. The system includes comprehensive inventory management, sales tracking, payment integration, and detailed reporting features. The code quality is excellent, the system is secure, and it handles high transaction volumes without any issues. Professional, knowledgeable, and always available for support. Exceptional Laravel development skills!',
                        'rating' => 5,
                        'icon_class' => 'fas fa-user-tie'
                    ],
                    (object)[
                        'client_name' => 'Emily Rodriguez',
                        'client_role' => 'Marketing Director',
                        'company' => 'Creative Marketing Solutions',
                        'project_type' => 'Business Website',
                        'content' => 'Our new business website is exactly what we needed. The developer created a modern, responsive design that perfectly represents our brand. The custom PHP backend they developed is robust and scalable. The website performance is excellent, and the SEO optimization has significantly improved our online visibility. Great attention to detail, creative solutions, and timely delivery. Would definitely work with them again for future projects.',
                        'rating' => 5,
                        'icon_class' => 'fas fa-user'
                    ],
                    (object)[
                        'client_name' => 'David Thompson',
                        'client_role' => 'CTO',
                        'company' => 'Startup Tech Co.',
                        'project_type' => 'SaaS Application',
                        'content' => 'We needed a scalable SaaS application built with Laravel, and this developer exceeded our expectations. The application architecture is well-designed, the code is clean and maintainable, and the API integration was seamless. The frontend built with modern technologies is intuitive and user-friendly. Excellent technical expertise, problem-solving skills, and ability to deliver complex projects on time. Top-notch web development services!',
                        'rating' => 5,
                        'icon_class' => 'fas fa-user-tie'
                    ],
                    (object)[
                        'client_name' => 'Lisa Anderson',
                        'client_role' => 'E-Commerce Manager',
                        'company' => 'Retail Solutions Ltd.',
                        'project_type' => 'Custom Web Application',
                        'content' => 'The custom web application developed for our business has transformed our operations. Built with Laravel and PHP, the application handles our complex requirements efficiently. The developer\'s expertise in database design, API development, and security best practices is evident in every aspect of the project. Responsive, reliable, and always willing to go the extra mile. Outstanding web developer with exceptional Laravel and PHP skills!',
                        'rating' => 5,
                        'icon_class' => 'fas fa-user'
                    ],
                ];
            @endphp
            @foreach($testimonials as $index => $testimonial)
            <article class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300"
                     data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;"
                     itemscope itemtype="https://schema.org/Review">
                {{-- Client Info --}}
                <div class="flex items-center mb-6" itemprop="author" itemscope itemtype="https://schema.org/Person">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center mr-4">
                        <i class="{{ $testimonial->icon_class ?? 'fas fa-user' }} text-2xl text-white" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg text-gray-900 dark:text-white" itemprop="name">{{ $testimonial->client_name }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400" itemprop="jobTitle">{{ $testimonial->client_role }}</p>
                        @if($testimonial->company)
                        <p class="text-xs text-gray-500 dark:text-gray-500" itemprop="worksFor">{{ $testimonial->company }}</p>
                        @endif
                    </div>
                </div>
                
                {{-- Project Type Badge --}}
                @if(isset($testimonial->project_type))
                <div class="mb-4">
                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full text-xs font-medium">
                        <i class="fas fa-folder mr-1" aria-hidden="true"></i>
                        {{ $testimonial->project_type }}
                    </span>
                </div>
                @endif
                
                {{-- Content --}}
                <div class="mb-6" itemprop="reviewBody">
                    <p class="text-gray-700 dark:text-gray-300 italic relative pl-4">
                        <i class="fas fa-quote-left absolute left-0 top-0 text-2xl text-gray-300 dark:text-gray-600" aria-hidden="true"></i>
                        {{ $testimonial->content }}
                    </p>
                </div>
                
                {{-- Rating --}}
                <div class="flex items-center justify-between" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                    <div class="flex items-center">
                        <div class="flex text-yellow-400 mr-3" aria-label="Rating: {{ $testimonial->rating ?? 5 }} out of 5 stars">
                            @for($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                            <i class="fas fa-star text-lg" aria-hidden="true"></i>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">
                            <span itemprop="ratingValue">{{ $testimonial->rating ?? '5' }}</span>.0 
                            <span itemprop="bestRating" class="hidden">5</span>
                            Rating
                        </span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        {{-- Testimonials Summary --}}
        <div class="mt-16 text-center" data-animate="fade-in-up">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-800 dark:to-gray-700 rounded-2xl p-8 md:p-12">
                <div class="flex items-center justify-center mb-4">
                    <div class="flex text-yellow-400 text-2xl mr-4">
                        @for($i = 0; $i < 5; $i++)
                        <i class="fas fa-star" aria-hidden="true"></i>
                        @endfor
                    </div>
                    <span class="text-3xl font-bold text-gray-900 dark:text-white">5.0</span>
                    <span class="text-xl text-gray-600 dark:text-gray-400 ml-2">Average Rating</span>
                </div>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-6 max-w-2xl mx-auto">
                    Join dozens of satisfied clients who have trusted me with their web development projects. From Laravel applications to WordPress websites, I deliver exceptional results that exceed expectations.
                </p>
                <a href="{{ route('contact') }}" 
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg hover:shadow-xl hover:shadow-green-500/30 transition-all duration-300 transform hover:-translate-y-1"
                   aria-label="Get started with your web development project">
                    <i class="fas fa-handshake mr-2" aria-hidden="true"></i>
                    Become Our Next Success Story
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Final CTA --}}
<section id="get-started" class="py-20 relative overflow-hidden" style="background-color: #1e2836;">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.2"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">&lt;code&gt;</div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 2s;">{ }</div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-animate="fade-in-up">
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
            Ready to Start Your Web Development Project?
        </h2>
        
        <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto">
            Let's collaborate to turn your ideas into reality. Whether you need <strong class="text-white">Laravel development</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">custom web applications</strong>, <strong class="text-white">responsive web design</strong>, or <strong class="text-white">e-commerce solutions</strong>, I'm here to help. Professional web development services tailored to your business needs.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="{{ route('contact') }}" 
               class="group px-10 py-4 bg-white text-blue-600 rounded-xl font-bold text-lg hover:shadow-2xl hover:shadow-white/30 transition-all duration-300 transform hover:-translate-y-1"
               aria-label="Get started with web development project - Contact for Laravel, PHP, WordPress development">
                <span class="flex items-center justify-center gap-3">
                    <i class="fas fa-rocket text-xl group-hover:rotate-12 transition-transform" aria-hidden="true"></i>
                    Start Your Web Development Project
                </span>
            </a>
            
            <a href="{{ route('portfolio') }}" 
               class="group px-10 py-4 bg-white/10 backdrop-blur-sm border-2 border-white/20 text-white rounded-xl font-bold text-lg hover:bg-white/20 hover:border-white/40 transition-all duration-300 transform hover:-translate-y-1"
               aria-label="View web development portfolio and previous projects">
                <span class="flex items-center justify-center gap-3">
                    <i class="fas fa-briefcase text-xl group-hover:scale-110 transition-transform" aria-hidden="true"></i>
                    View My Portfolio
                </span>
            </a>
        </div>
        
        {{-- Additional SEO Content --}}
        <div class="mt-12 pt-8 border-t border-white/10">
            <p class="text-gray-400 text-sm max-w-2xl mx-auto">
                <strong class="text-white">Expert Web Developer</strong> specializing in <strong class="text-white">Laravel framework</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress customization</strong>, <strong class="text-white">responsive web design</strong>, <strong class="text-white">custom web applications</strong>, and <strong class="text-white">full-stack web development</strong>. Get professional web development services with modern technologies, clean code, and exceptional results.
            </p>
        </div>
        
        <div class="mt-10 text-gray-300 text-sm flex flex-wrap justify-center gap-6">
            <p><i class="fas fa-check-circle text-green-400 mr-2" aria-hidden="true"></i> Free initial consultation</p>
            <p><i class="fas fa-check-circle text-green-400 mr-2" aria-hidden="true"></i> Detailed project proposal</p>
            <p><i class="fas fa-check-circle text-green-400 mr-2" aria-hidden="true"></i> Flexible engagement models</p>
        </div>
    </div>
</section>

{{-- Additional JavaScript --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Animate all sections
        document.querySelectorAll('section').forEach((section, index) => {
            if (index > 0) {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                section.style.transition = 'all 0.8s ease-out';
                observer.observe(section);
            }
        });
        
        // Animate elements with data-animate
        document.querySelectorAll('[data-animate]').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
        
        // Contact form enhancement
        const contactForm = document.querySelector('form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
                    submitBtn.disabled = true;
                }
            });
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endsection