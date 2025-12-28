@extends('layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900 text-white py-24 lg:py-32">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-br from-blue-600/20 to-purple-600/20 rounded-full blur-3xl"></div>
    </div>
    
    <!-- Floating Icons -->
    <div class="absolute top-20 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">
        <i class="fas fa-cogs text-white" aria-hidden="true"></i>
    </div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 1s;">
        <i class="fas fa-palette text-white" aria-hidden="true"></i>
    </div>
    <div class="absolute top-1/2 right-1/4 text-4xl opacity-10 animate-float" style="animation-delay: 2s;">
        <i class="fas fa-rocket text-white" aria-hidden="true"></i>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-semibold mb-6">
                <i class="fas fa-cogs mr-2" aria-hidden="true"></i> Professional Expertise
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Professional <span class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">Web Development Services</span>
            </h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Comprehensive <strong>web development services</strong> including <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, <strong>custom web applications</strong>, <strong>responsive web design</strong>, and <strong>e-commerce solutions</strong>. Expert full-stack web developer delivering exceptional digital solutions tailored to transform your business and drive growth.
            </p>
        </div>
    </div>
</section>

{{-- Services Overview --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-900/30 dark:to-purple-900/30 text-blue-600 dark:text-blue-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-star mr-2" aria-hidden="true"></i> Professional Web Development Services
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Comprehensive <span class="bg-gradient-to-r from-blue-500 to-purple-500 bg-clip-text text-transparent">Web Development Solutions</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                From concept to deployment, I provide end-to-end <strong>web development solutions</strong> including <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, <strong>custom web applications</strong>, <strong>responsive web design</strong>, <strong>e-commerce solutions</strong>, and <strong>UI/UX design</strong> that deliver exceptional results for your business.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $services = [
                    [
                        'title' => 'Custom Web Development',
                        'description' => 'Professional <strong>Laravel development</strong> and <strong>PHP development</strong> services. Tailored web applications built with modern frameworks including Laravel, PHP, Vue.js, and React for optimal performance, scalability, and security. Full-stack web development solutions customized to your business requirements.',
                        'icon' => 'fas fa-code',
                        'color' => 'from-blue-500 to-cyan-500',
                        'features' => ['Laravel Framework Development', 'PHP Backend Development', 'RESTful API Integration', 'Custom CMS Development', 'Database Design & Optimization', 'Full-Stack Solutions']
                    ],
                    [
                        'title' => 'UI/UX Design Services',
                        'description' => 'Expert <strong>UI/UX design</strong> services creating user-centered designs that enhance engagement and drive conversions. Beautiful, intuitive interfaces with responsive web design principles, mobile-first approach, and accessibility standards.',
                        'icon' => 'fas fa-palette',
                        'color' => 'from-purple-500 to-pink-500',
                        'features' => ['User Research & Wireframing', 'Interactive Prototyping', 'Responsive Web Design', 'User Experience Testing', 'Design Systems', 'Mobile App Design']
                    ],
                    [
                        'title' => 'E-Commerce Solutions',
                        'description' => 'Complete <strong>e-commerce development</strong> solutions with secure payment gateway integration, inventory management systems, and order processing. Custom e-commerce platforms built with Laravel, WooCommerce, or custom solutions.',
                        'icon' => 'fas fa-shopping-cart',
                        'color' => 'from-green-500 to-teal-500',
                        'features' => ['Shopping Cart Development', 'Payment Gateway Integration', 'Product Management System', 'Order Processing & Tracking', 'Inventory Management', 'Multi-vendor Support']
                    ],
                    [
                        'title' => 'SEO Optimization Services',
                        'description' => 'Comprehensive <strong>SEO optimization</strong> services to boost your online visibility. Technical SEO, on-page optimization, performance audits, and Schema.org markup implementation for better search engine rankings.',
                        'icon' => 'fas fa-search',
                        'color' => 'from-yellow-500 to-orange-500',
                        'features' => ['On-Page SEO Optimization', 'Technical SEO Audit', 'Performance Optimization', 'Schema Markup Implementation', 'Keyword Research', 'Content Optimization']
                    ],
                    [
                        'title' => 'Website Maintenance & Support',
                        'description' => 'Ongoing <strong>website maintenance</strong> and support services to keep your website secure, updated, and performing optimally. Regular updates, security patches, backups, and technical support.',
                        'icon' => 'fas fa-tools',
                        'color' => 'from-red-500 to-pink-500',
                        'features' => ['Security Updates & Patches', 'Performance Monitoring', 'Bug Fixes & Troubleshooting', 'Backup Management', 'Content Updates', '24/7 Support']
                    ],
                    [
                        'title' => 'WordPress Development',
                        'description' => 'Expert <strong>WordPress development</strong> services including custom WordPress themes, plugins, and websites tailored to your specific business needs. WooCommerce integration and performance optimization.',
                        'icon' => 'fab fa-wordpress',
                        'color' => 'from-indigo-500 to-blue-500',
                        'features' => ['Custom WordPress Themes', 'Plugin Development', 'WooCommerce Integration', 'Performance Optimization', 'WordPress Migration', 'Security Hardening']
                    ]
                ];
            @endphp
            
            @foreach($services as $index => $service)
            <article class="group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden"
                 data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;" itemscope itemtype="https://schema.org/Service">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br {{ $service['color'] }} opacity-10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-700"></div>
                
                <div class="relative z-10">
                    {{-- Icon --}}
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br {{ $service['color'] }} flex items-center justify-center mb-6">
                        <i class="{{ $service['icon'] }} text-3xl text-white" aria-hidden="true"></i>
                    </div>
                    
                    {{-- Title & Description --}}
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4" itemprop="name">{{ $service['title'] }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" itemprop="description">{!! $service['description'] !!}</p>
                    
                    {{-- Features --}}
                    <ul class="space-y-3 mb-8" itemprop="hasOfferCatalog" itemscope itemtype="https://schema.org/OfferCatalog">
                        @foreach($service['features'] as $feature)
                        <li class="flex items-center text-gray-700 dark:text-gray-300" itemprop="itemListElement" itemscope itemtype="https://schema.org/Offer">
                            <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span itemprop="name">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    
                    {{-- CTA --}}
                    <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="https://wa.me/923329911276?text=Hi, I'm interested in {{ urlencode($service['title']) }} service. Let's discuss!" 
                           target="_blank"
                           class="block w-full px-6 py-2 bg-gradient-to-r {{ $service['color'] }} text-white font-semibold text-center rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5"
                           aria-label="Contact via WhatsApp for {{ $service['title'] }} service">
                            <i class="fab fa-whatsapp mr-2" aria-hidden="true"></i> Let's Deal
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        {{-- Structured Data for Services --}}
        <script type="application/ld+json">
        @php
            $schemaServices = [
                [
                    '@type' => 'Service',
                    'serviceType' => 'Custom Web Development',
                    'name' => 'Custom Web Development Services',
                    'description' => 'Professional Laravel development and PHP development services. Tailored web applications built with modern frameworks.',
                    'provider' => [
                        '@type' => 'Person',
                        'name' => 'Web Developer',
                        'jobTitle' => 'Full-Stack Web Developer'
                    ],
                    'areaServed' => 'Worldwide',
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Web Development Services',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Laravel Framework Development']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'PHP Backend Development']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'RESTful API Integration']]
                        ]
                    ]
                ],
                [
                    '@type' => 'Service',
                    'serviceType' => 'WordPress Development',
                    'name' => 'WordPress Development Services',
                    'description' => 'Expert WordPress development services including custom themes, plugins, and WooCommerce integration.',
                    'provider' => [
                        '@type' => 'Person',
                        'name' => 'Web Developer',
                        'jobTitle' => 'Full-Stack Web Developer'
                    ]
                ],
                [
                    '@type' => 'Service',
                    'serviceType' => 'E-Commerce Solutions',
                    'name' => 'E-Commerce Development Services',
                    'description' => 'Complete e-commerce development solutions with secure payment integration and inventory management.',
                    'provider' => [
                        '@type' => 'Person',
                        'name' => 'Web Developer',
                        'jobTitle' => 'Full-Stack Web Developer'
                    ]
                ]
            ];
            $schemaData = [
                '@context' => 'https://schema.org',
                '@type' => 'ProfessionalService',
                'name' => 'Professional Web Development Services',
                'description' => 'Comprehensive web development services including Laravel, PHP, WordPress, custom web applications, e-commerce, and UI/UX design.',
                'serviceType' => 'Web Development',
                'provider' => [
                    '@type' => 'Person',
                    'name' => 'Web Developer',
                    'jobTitle' => 'Full-Stack Web Developer',
                    'description' => 'Expert Full-Stack Web Developer specializing in Laravel, PHP, WordPress, and modern web technologies.'
                ],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => 'Web Development Services Catalog',
                    'itemListElement' => $schemaServices
                ],
                'areaServed' => 'Worldwide',
                'url' => url('/services')
            ];
        @endphp
        {!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </div>
</section>

{{-- Process Timeline --}}
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-cyan-100 to-blue-100 dark:from-cyan-900/30 dark:to-blue-900/30 text-cyan-600 dark:text-cyan-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-project-diagram mr-2" aria-hidden="true"></i> Professional Web Development Process
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                How I <span class="bg-gradient-to-r from-cyan-500 to-blue-500 bg-clip-text text-transparent">Work</span> - Web Development Process
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                A structured, transparent <strong>web development process</strong> to ensure your <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, or <strong>custom web application</strong> project's success from start to finish. Proven methodology delivering exceptional results.
            </p>
        </div>
        
        <div class="relative" data-animate="fade-in-up" style="animation-delay: 0.2s;">
            <!-- Timeline Line -->
            <div class="hidden md:block absolute left-8 md:left-1/2 transform md:-translate-x-1/2 h-full w-1 bg-gradient-to-b from-blue-500 via-purple-500 to-pink-500"></div>
            
            <div class="space-y-8 md:space-y-12">
                @php
                    $processSteps = [
                        [
                            'step' => '01',
                            'title' => 'Discovery & Consultation',
                            'description' => 'Comprehensive discussion about your project requirements, business goals, target audience, and technical expectations. I analyze your needs for <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, or <strong>custom web applications</strong> to understand your vision and create the perfect solution.',
                            'icon' => 'fas fa-search',
                            'color' => 'blue',
                            'duration' => '1-2 Days',
                            'details' => ['Requirements gathering', 'Business analysis', 'Technical consultation', 'Competitor research', 'Project scope definition']
                        ],
                        [
                            'step' => '02',
                            'title' => 'Planning & Strategy',
                            'description' => 'I create a detailed project plan, timeline, technical architecture, and technology stack selection for your approval. This includes database design, API architecture, security considerations, and scalable solutions tailored to your business needs.',
                            'icon' => 'fas fa-clipboard-list',
                            'color' => 'purple',
                            'duration' => '2-3 Days',
                            'details' => ['Technical architecture design', 'Project timeline creation', 'Technology stack selection', 'Database design', 'Security planning']
                        ],
                        [
                            'step' => '03',
                            'title' => 'Design & Prototyping',
                            'description' => 'User-centered design process with wireframes, mockups, and interactive prototypes. Responsive web design principles, UI/UX best practices, and accessibility standards are applied for optimal user experience across all devices.',
                            'icon' => 'fas fa-palette',
                            'color' => 'pink',
                            'duration' => '3-5 Days',
                            'details' => ['Wireframing & mockups', 'UI/UX design', 'Interactive prototyping', 'Responsive design', 'Design system creation']
                        ],
                        [
                            'step' => '04',
                            'title' => 'Development & Coding',
                            'description' => 'Professional development using Laravel framework, PHP, modern JavaScript frameworks, and best coding practices. Regular updates, code reviews, version control, and clean, maintainable code following industry standards and security protocols.',
                            'icon' => 'fas fa-code',
                            'color' => 'green',
                            'duration' => 'Variable',
                            'details' => ['Laravel/PHP development', 'Frontend development', 'API integration', 'Database implementation', 'Version control & deployment']
                        ],
                        [
                            'step' => '05',
                            'title' => 'Testing & Quality Assurance',
                            'description' => 'Rigorous testing including functionality testing, performance optimization, security testing, cross-browser compatibility, mobile responsiveness testing, and quality assurance to ensure optimal performance and user experience.',
                            'icon' => 'fas fa-check-circle',
                            'color' => 'yellow',
                            'duration' => '2-3 Days',
                            'details' => ['Functionality testing', 'Performance optimization', 'Security testing', 'Cross-browser testing', 'Mobile responsiveness']
                        ],
                        [
                            'step' => '06',
                            'title' => 'Launch & Support',
                            'description' => 'Professional deployment, server configuration, domain setup, SSL certificate installation, and ongoing maintenance support. Regular backups, security updates, performance monitoring, and technical support to ensure everything runs smoothly.',
                            'icon' => 'fas fa-rocket',
                            'color' => 'orange',
                            'duration' => '1 Day',
                            'details' => ['Server deployment', 'Domain & SSL setup', 'Performance monitoring', 'Security updates', 'Ongoing support']
                        ]
                    ];
                @endphp
                
                @foreach($processSteps as $index => $step)
                <div class="relative flex flex-col md:flex-row items-center {{ $index % 2 === 0 ? 'md:flex-row-reverse' : '' }}">
                    {{-- Content --}}
                    <div class="md:w-1/2 {{ $index % 2 === 0 ? 'md:pr-12 md:text-right' : 'md:pl-12' }}">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300 group/step">
                            <div class="flex items-center mb-4 {{ $index % 2 === 0 ? 'md:justify-end' : '' }}">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-{{ $step['color'] }}-500 to-{{ $step['color'] }}-600 flex items-center justify-center text-xl font-bold text-white mr-4 group-hover/step:scale-110 transition-transform duration-300">
                                    <i class="{{ $step['icon'] }}" aria-hidden="true"></i>
                                </div>
                                <div class="{{ $index % 2 === 0 ? 'md:text-right' : '' }}">
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-1">{{ $step['title'] }}</h4>
                                    <span class="inline-block px-3 py-1 bg-gradient-to-r from-{{ $step['color'] }}-500/10 to-{{ $step['color'] }}-600/10 border border-{{ $step['color'] }}-500/20 rounded-full text-sm text-{{ $step['color'] }}-600 dark:text-{{ $step['color'] }}-400">
                                        <i class="fas fa-clock mr-1" aria-hidden="true"></i> {{ $step['duration'] }}
                                    </span>
                                </div>
                            </div>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                {!! $step['description'] !!}
                            </p>
                            @if(isset($step['details']) && !empty($step['details']))
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">What's Included:</p>
                                <ul class="space-y-2 {{ $index % 2 === 0 ? 'md:text-right' : '' }}">
                                    @foreach($step['details'] as $detail)
                                    <li class="flex items-center text-sm text-gray-600 dark:text-gray-400 {{ $index % 2 === 0 ? 'md:justify-end' : '' }}">
                                        @if($index % 2 === 0)
                                        <span class="ml-2">{{ $detail }}</span>
                                        <svg class="w-4 h-4 text-{{ $step['color'] }}-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        @else
                                        <svg class="w-4 h-4 text-{{ $step['color'] }}-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span>{{ $detail }}</span>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Timeline Dot --}}
                    <div class="absolute left-8 md:left-1/2 transform md:-translate-x-1/2 w-8 h-8 rounded-full bg-gradient-to-br from-{{ $step['color'] }}-500 to-{{ $step['color'] }}-600 border-4 border-white dark:border-gray-900 z-10 group-hover:scale-125 transition-transform duration-300"></div>
                    
                    {{-- Empty Space --}}
                    <div class="md:w-1/2 {{ $index % 2 === 0 ? 'md:pl-12' : 'md:pr-12' }}"></div>
                </div>
                @endforeach
            </div>
        </div>
        
        {{-- HowTo Structured Data --}}
        <script type="application/ld+json">
        @php
            $howToSteps = [
                [
                    '@type' => 'HowToStep',
                    'position' => 1,
                    'name' => 'Discovery & Consultation',
                    'text' => 'Comprehensive discussion about project requirements, business goals, target audience, and technical expectations.',
                    'duration' => 'P1D'
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 2,
                    'name' => 'Planning & Strategy',
                    'text' => 'Create detailed project plan, timeline, technical architecture, and technology stack selection.',
                    'duration' => 'P2D'
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 3,
                    'name' => 'Design & Prototyping',
                    'text' => 'User-centered design process with wireframes, mockups, and interactive prototypes.',
                    'duration' => 'P3D'
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 4,
                    'name' => 'Development & Coding',
                    'text' => 'Professional development using Laravel framework, PHP, modern JavaScript frameworks, and best coding practices.',
                    'duration' => 'Variable'
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 5,
                    'name' => 'Testing & Quality Assurance',
                    'text' => 'Rigorous testing including functionality, performance, security, and cross-browser compatibility.',
                    'duration' => 'P2D'
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 6,
                    'name' => 'Launch & Support',
                    'text' => 'Professional deployment, server configuration, and ongoing maintenance support.',
                    'duration' => 'P1D'
                ]
            ];
            $howToSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'HowTo',
                'name' => 'Professional Web Development Process',
                'description' => 'A comprehensive guide to our professional web development process from discovery to launch.',
                'step' => $howToSteps,
                'totalTime' => 'Variable based on project scope'
            ];
        @endphp
        {!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </div>
</section>

{{-- Technology Stack --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 text-indigo-600 dark:text-indigo-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-tools mr-2" aria-hidden="true"></i> Professional Technology Stack
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Tools & <span class="bg-gradient-to-r from-indigo-500 to-purple-500 bg-clip-text text-transparent">Technologies</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                Modern technologies and frameworks I use to build exceptional digital solutions. Expert in <strong>Laravel framework</strong>, <strong>PHP development</strong>, <strong>WordPress</strong>, <strong>JavaScript frameworks</strong>, and modern web development tools.
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @php
                $technologies = [
                    ['name' => 'Laravel', 'icon' => 'fab fa-laravel', 'color' => 'from-red-500 to-orange-500'],
                    ['name' => 'PHP', 'icon' => 'fab fa-php', 'color' => 'from-blue-500 to-purple-500'],
                    ['name' => 'Vue.js', 'icon' => 'fab fa-vuejs', 'color' => 'from-green-500 to-teal-500'],
                    ['name' => 'React', 'icon' => 'fab fa-react', 'color' => 'from-cyan-500 to-blue-500'],
                    ['name' => 'JavaScript', 'icon' => 'fab fa-js', 'color' => 'from-yellow-500 to-orange-500'],
                    ['name' => 'Tailwind CSS', 'icon' => 'fab fa-css3-alt', 'color' => 'from-blue-400 to-cyan-400'],
                    ['name' => 'MySQL', 'icon' => 'fas fa-database', 'color' => 'from-orange-500 to-yellow-500'],
                    ['name' => 'PostgreSQL', 'icon' => 'fas fa-database', 'color' => 'from-indigo-500 to-blue-500'],
                    ['name' => 'Docker', 'icon' => 'fab fa-docker', 'color' => 'from-blue-600 to-cyan-600'],
                    ['name' => 'AWS', 'icon' => 'fab fa-aws', 'color' => 'from-yellow-600 to-orange-600'],
                    ['name' => 'Git', 'icon' => 'fab fa-git-alt', 'color' => 'from-gray-600 to-gray-800'],
                    ['name' => 'WordPress', 'icon' => 'fab fa-wordpress', 'color' => 'from-blue-300 to-cyan-300'],
                ];
            @endphp
            
            @foreach($technologies as $index => $tech)
            <div class="group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
                 data-animate="fade-in-up" style="animation-delay: {{ $index * 0.05 }}s;">
                <div class="absolute inset-0 bg-gradient-to-br {{ $tech['color'] }} opacity-0 group-hover:opacity-5 rounded-xl transition-opacity duration-300"></div>
                <div class="relative">
                    <div class="text-4xl mb-4 text-center">
                        <i class="{{ $tech['icon'] }} text-5xl" aria-hidden="true"></i>
                    </div>
                    <div class="text-center">
                        <div class="font-bold text-gray-900 dark:text-white">{{ $tech['name'] }}</div>
                        <div class="h-1 w-12 bg-gradient-to-r {{ $tech['color'] }} rounded-full mx-auto mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Pricing Plans --}}
<section class="py-20 bg-gradient-to-br from-gray-900 via-purple-900 to-black text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-tags mr-2" aria-hidden="true"></i> Transparent Pricing
            </span>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                Flexible <span class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">Pricing Plans</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Choose the <strong>web development</strong> plan that best fits your needs and budget. Professional <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, and <strong>custom web applications</strong> with transparent pricing. Custom quotes available for unique projects and enterprise solutions.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $plans = [
                    [
                        'name' => 'Basic',
                        'description' => 'Perfect for small businesses and startups looking for professional web presence',
                        'features' => ['Responsive Website Development', 'Basic SEO Optimization Setup', 'Contact Form Integration', 'Up to 5 Pages', 'Mobile-Responsive Design', '3 Months Technical Support', 'Basic Security Setup'],
                        'color' => 'from-blue-500 to-cyan-500',
                        'highlight' => false
                    ],
                    [
                        'name' => 'Professional',
                        'description' => 'Ideal for growing businesses and e-commerce requiring advanced web solutions',
                        'features' => ['Custom Web Application Development', 'Laravel/PHP Development', 'E-commerce Setup & Integration', 'Advanced SEO Optimization', 'Unlimited Pages', 'Payment Gateway Integration', '6 Months Support', 'API Integration', 'Database Design'],
                        'color' => 'from-purple-500 to-pink-500',
                        'highlight' => true
                    ],
                    [
                        'name' => 'Enterprise',
                        'description' => 'Tailored solutions for large organizations requiring scalable web applications',
                        'features' => ['Full-Stack Web Development', 'Scalable Architecture Design', 'Custom Features Development', 'Priority Support 24/7', 'Maintenance Plan Included', 'Security Audit & Hardening', 'Performance Optimization', 'Dedicated Project Manager'],
                        'color' => 'from-green-500 to-teal-500',
                        'highlight' => false
                    ]
                ];
            @endphp
            
            @foreach($plans as $index => $plan)
            <div class="group relative bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:border-white/20 transition-all duration-300 transform hover:-translate-y-2"
                 data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
                @if($plan['highlight'])
                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                    <span class="px-4 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm font-semibold rounded-full">
                        Most Popular
                    </span>
                </div>
                @endif
                
                <div class="relative z-10">
                    {{-- Plan Name --}}
                    <h3 class="text-2xl font-bold mb-2">{{ $plan['name'] }}</h3>
                    <p class="text-gray-300 mb-6">{!! $plan['description'] !!}</p>
                    
                    {{-- Features --}}
                    <ul class="space-y-3 mb-8">
                        @foreach($plan['features'] as $feature)
                        <li class="flex items-center text-gray-300">
                            <svg class="w-5 h-5 text-green-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    
                    {{-- CTA --}}
                    <a href="https://wa.me/923329911276?text=Hi, I'm interested in the {{ urlencode($plan['name']) }} package. Let's discuss!" 
                       target="_blank"
                       class="block w-full py-3 bg-gradient-to-r {{ $plan['color'] }} text-white font-semibold text-center rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105"
                       aria-label="Contact via WhatsApp for {{ $plan['name'] }} package">
                        <i class="fab fa-whatsapp mr-2" aria-hidden="true"></i> Let's Deal
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ Section --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-orange-100 to-red-100 dark:from-orange-900/30 dark:to-red-900/30 text-orange-600 dark:text-orange-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-question-circle mr-2" aria-hidden="true"></i> Common Questions
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Frequently Asked <span class="bg-gradient-to-r from-orange-500 to-red-500 bg-clip-text text-transparent">Questions</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                Get answers to common questions about <strong>web development services</strong>, <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, and <strong>custom web applications</strong>.
            </p>
        </div>
        
        <div class="max-w-3xl mx-auto" data-animate="fade-in-up" style="animation-delay: 0.2s;">
            <div class="space-y-6">
                @php
                $faqs = [
                    [
                        'question' => 'How long does a typical web development project take?',
                        'answer' => 'Project timelines vary based on complexity and scope. A basic <strong>responsive website</strong> typically takes 2-3 weeks, while <strong>custom web applications</strong> built with <strong>Laravel framework</strong> or <strong>PHP development</strong> can take 4-8 weeks. Complex <strong>e-commerce solutions</strong> or enterprise applications may require 8-12 weeks. I provide detailed timelines and milestones during the consultation phase, ensuring transparency throughout the <strong>web development process</strong>.'
                    ],
                    [
                        'question' => 'What is your pricing structure for web development services?',
                        'answer' => 'I offer both fixed-price projects and hourly rates for <strong>web development services</strong>. Simple websites have transparent fixed pricing, while complex <strong>Laravel development</strong>, <strong>PHP development</strong>, or <strong>custom web applications</strong> are quoted based on specific requirements. All pricing is transparent with no hidden fees. I provide detailed project proposals outlining deliverables, timelines, and costs for <strong>WordPress development</strong>, <strong>e-commerce solutions</strong>, and other services.'
                    ],
                    [
                        'question' => 'Do you provide ongoing website maintenance and support?',
                        'answer' => 'Yes, I offer comprehensive <strong>website maintenance</strong> plans that include regular updates, security patches, backups, performance monitoring, and technical support. This ensures your <strong>Laravel application</strong>, <strong>PHP website</strong>, or <strong>WordPress site</strong> remains secure, updated, and performs optimally. Maintenance plans are customizable based on your needs, covering everything from bug fixes to feature additions and security hardening.'
                    ],
                    [
                        'question' => 'What web development technologies do you specialize in?',
                        'answer' => 'I specialize in modern web development technologies including <strong>Laravel framework</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, Vue.js, React, and modern JavaScript frameworks. I also work extensively with MySQL, PostgreSQL databases, Docker for containerization, AWS for cloud hosting, Git for version control, and various CMS platforms. My expertise covers <strong>full-stack web development</strong>, <strong>responsive web design</strong>, API development, and <strong>custom web applications</strong>.'
                    ],
                    [
                        'question' => 'Will my website be mobile-friendly and responsive?',
                        'answer' => 'Absolutely! All websites I create are fully <strong>responsive</strong> and optimized for mobile devices using a mobile-first <strong>responsive web design</strong> approach. This ensures optimal user experience across smartphones, tablets, and desktops. Whether it\'s <strong>Laravel development</strong>, <strong>PHP development</strong>, or <strong>WordPress development</strong>, all solutions are built with responsive design principles, performance optimization, and mobile usability best practices.'
                    ],
                    [
                        'question' => 'How do we communicate during the web development project?',
                        'answer' => 'I provide regular updates and maintain clear communication throughout your <strong>web development</strong> project via email, video calls, and project management tools. You\'ll have access to a project dashboard where you can track progress, review milestones, provide feedback, and request changes. For <strong>Laravel development</strong>, <strong>PHP development</strong>, or <strong>WordPress development</strong> projects, I schedule regular check-ins and provide code reviews, ensuring transparency and collaboration every step of the way.'
                    ],
                    [
                        'question' => 'Do you provide SEO optimization with web development?',
                        'answer' => 'Yes, I offer comprehensive <strong>SEO optimization</strong> services as part of my <strong>web development</strong> packages. This includes on-page SEO, technical SEO, performance optimization, Schema.org markup, mobile optimization, and keyword research. For <strong>Laravel development</strong> and <strong>PHP development</strong> projects, I implement SEO best practices from the ground up, ensuring your website ranks well in search engines. Additional <strong>SEO services</strong> can be included in your package or provided separately.'
                    ],
                    [
                        'question' => 'Can you help with e-commerce development and online stores?',
                        'answer' => 'Absolutely! I provide comprehensive <strong>e-commerce development</strong> services including shopping cart development, payment gateway integration (Stripe, PayPal, etc.), product management systems, inventory management, order processing, and multi-vendor support. Whether you need a <strong>custom e-commerce solution</strong> built with <strong>Laravel</strong> and <strong>PHP</strong>, or a <strong>WooCommerce</strong> setup for <strong>WordPress</strong>, I can create a secure, scalable online store tailored to your business needs.'
                    ]
                ];
                @endphp
                
                @foreach($faqs as $index => $faq)
                <div class="group bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow duration-300" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                    <button class="flex justify-between items-center w-full text-left group" onclick="toggleFAQ(this)" aria-expanded="false" aria-controls="faq-answer-{{ $index }}">
                        <span class="text-lg font-semibold text-gray-900 dark:text-white" itemprop="name">{{ $faq['question'] }}</span>
                        <svg class="w-6 h-6 text-gray-500 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>   
                    <div id="faq-answer-{{ $index }}" class="mt-4 text-gray-600 dark:text-gray-400 hidden" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                        <div itemprop="text">{!! $faq['answer'] !!}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        {{-- FAQ Structured Data --}}
        <script type="application/ld+json">
        @php
            $faqSchemaItems = [];
            foreach($faqs as $faq) {
                $faqSchemaItems[] = [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => strip_tags($faq['answer'])
                    ]
                ];
            }
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqSchemaItems
            ];
        @endphp
        {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </div>
</section>

{{-- Final CTA --}}
<section id="get-started" class="py-20 relative overflow-hidden" style="background-color: #1e2836;">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.2"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">
        <i class="fas fa-briefcase text-white" aria-hidden="true"></i>
    </div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 2s;">
        <i class="fas fa-rocket text-white" aria-hidden="true"></i>
    </div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-animate="fade-in-up">
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
            Ready to Transform Your Digital Presence?
        </h2>
        
        <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto">
            Let's collaborate to build a solution that drives results. Whether you need <strong class="text-white">Laravel development</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">custom web applications</strong>, <strong class="text-white">responsive web design</strong>, <strong class="text-white">e-commerce solutions</strong>, or <strong class="text-white">full-stack web development</strong>, I'm here to help bring your vision to life. Professional web development services that exceed expectations.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="{{ route('contact') }}" 
               class="group px-10 py-4 bg-white text-blue-600 rounded-xl font-bold text-lg hover:shadow-2xl hover:shadow-white/30 transition-all duration-300 transform hover:-translate-y-1"
               aria-label="Get started with your web development project - Contact for professional services">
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
                <strong class="text-white">Expert Full-Stack Web Developer</strong> specializing in <strong class="text-white">Laravel framework</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">custom web applications</strong>, <strong class="text-white">responsive web design</strong>, <strong class="text-white">e-commerce solutions</strong>, and <strong class="text-white">full-stack web development</strong>. Get professional web development services with modern technologies, clean code, exceptional results, and ongoing support.
            </p>
        </div>
        
        <div class="mt-10 text-gray-300 text-sm flex flex-wrap justify-center gap-6">
            <p><i class="fas fa-check-circle text-green-400 mr-2" aria-hidden="true"></i> Free initial consultation</p>
            <p><i class="fas fa-check-circle text-green-400 mr-2" aria-hidden="true"></i> Detailed project proposal</p>
            <p><i class="fas fa-check-circle text-green-400 mr-2" aria-hidden="true"></i> 100% satisfaction guaranteed</p>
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
        
        // Animate elements with data-animate
        document.querySelectorAll('[data-animate]').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
        
        // FAQ toggle functionality
        function toggleFAQ(button) {
            const content = button.nextElementSibling;
            const icon = button.querySelector('svg');
            
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
        
        // Add click handlers to FAQ buttons
        document.querySelectorAll('[onclick*="toggleFAQ"]').forEach(button => {
            button.addEventListener('click', function(e) {
                if (e.target.tagName === 'svg' || e.target.tagName === 'path') {
                    toggleFAQ(this.parentElement);
                }
            });
        });
        
        // Smooth scroll for contact links
        document.querySelectorAll('a[href^="{{ route("contact") }}"]').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.hash) {
                    e.preventDefault();
                    const targetId = this.hash;
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    });
</script>
@endsection