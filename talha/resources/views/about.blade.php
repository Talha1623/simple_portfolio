@extends('layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-purple-900 to-black text-white py-24 lg:py-32">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">&lt;/&gt;</div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 1s;">{ }</div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-semibold mb-6">
                <i class="fas fa-user mr-2"></i> My Journey
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Crafting Digital
                <span class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">
                    Solutions
                </span>
                With Passion
            </h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Passionate Full-Stack Developer specializing in creating beautiful, functional, and scalable web applications that deliver exceptional user experiences. Expert in <strong class="text-white">Laravel development</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">responsive web design</strong>, and <strong class="text-white">custom web application development</strong>. Building modern, high-performance websites and web applications with clean code and best practices.
            </p>
        </div>
    </div>
</section>

{{-- Personal Story --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="order-2 lg:order-1" data-animate="fade-in-up">
                <div class="relative">
                    <!-- Profile Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 p-8 rounded-2xl shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-full -translate-y-16 translate-x-16"></div>
                        
                        <div class="relative z-10">
                            <div class="w-48 h-48 mx-auto mb-6 relative group">
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full blur-xl opacity-50 group-hover:opacity-70 transition-opacity duration-300"></div>
                                <div class="w-48 h-48 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-7xl relative z-10 transform group-hover:scale-105 transition-transform duration-300">
                                    👨‍💻
                                </div>
                            </div>
                            
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 text-center">Full-Stack Developer</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-center mb-4">Laravel | PHP | Vue.js | React</p>
                            
                            <div class="flex flex-wrap justify-center gap-3 mt-6">
                                <span class="px-4 py-2 bg-gradient-to-r from-blue-500/10 to-blue-500/5 border border-blue-500/20 rounded-full text-sm text-blue-600 dark:text-blue-400">
                                    <i class="fas fa-code mr-1"></i> Web Development
                                </span>
                                <span class="px-4 py-2 bg-gradient-to-r from-purple-500/10 to-purple-500/5 border border-purple-500/20 rounded-full text-sm text-purple-600 dark:text-purple-400">
                                    <i class="fas fa-palette mr-1"></i> UI/UX Design
                                </span>
                                <span class="px-4 py-2 bg-gradient-to-r from-green-500/10 to-green-500/5 border border-green-500/20 rounded-full text-sm text-green-600 dark:text-green-400">
                                    <i class="fas fa-server mr-1"></i> Backend
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 mt-8">
                        <div class="text-center p-4 bg-gradient-to-br from-blue-500/5 to-blue-500/0 border border-blue-500/10 rounded-xl">
                            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mb-1">{{ $stats['experience_years'] ?? '5+' }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Years Experience</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-br from-purple-500/5 to-purple-500/0 border border-purple-500/10 rounded-xl">
                            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400 mb-1">{{ $stats['projects_count'] ?? '50+' }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Projects</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-br from-green-500/5 to-green-500/0 border border-green-500/10 rounded-xl">
                            <div class="text-2xl font-bold text-green-600 dark:text-green-400 mb-1">{{ $stats['clients_count'] ?? '30+' }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Clients</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="order-1 lg:order-2" data-animate="fade-in-up" style="animation-delay: 0.2s;">
                <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-cyan-100 dark:from-blue-900/30 dark:to-cyan-900/30 text-blue-600 dark:text-blue-400 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-book-open mr-2"></i> My Story
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">
                    From Curiosity to <span class="bg-gradient-to-r from-blue-500 to-cyan-500 bg-clip-text text-transparent">Craftsmanship</span>
                </h2>
                
                <div class="space-y-5">
                    <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                        My journey into <strong class="text-gray-900 dark:text-white">web development</strong> began with a simple question: <span class="font-semibold text-gray-900 dark:text-white">"How do websites work?"</span> That curiosity sparked a passion that has evolved into a fulfilling career crafting digital experiences. Today, I specialize in <strong class="text-blue-600 dark:text-blue-400">Laravel framework development</strong>, <strong class="text-purple-600 dark:text-purple-400">PHP programming</strong>, <strong class="text-cyan-600 dark:text-cyan-400">WordPress development and customization</strong>, <strong class="text-green-600 dark:text-green-400">responsive web design</strong>, and modern web technologies.
                    </p>
                    
                    <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                        Over the years, I've honed my skills as a <strong class="text-gray-900 dark:text-white">full-stack web developer</strong>, mastering <span class="font-semibold text-blue-600 dark:text-blue-400">Laravel application development</span>, <span class="font-semibold text-purple-600 dark:text-purple-400">PHP backend development</span>, <span class="font-semibold text-green-600 dark:text-green-400">MySQL database design</span>, <span class="font-semibold text-orange-600 dark:text-orange-400">RESTful API development</span>, <span class="font-semibold text-indigo-600 dark:text-indigo-400">JavaScript frontend development</span>, and modern web technologies. I transform complex business requirements into elegant, scalable <strong class="text-gray-900 dark:text-white">web applications</strong>. My expertise includes <strong class="text-gray-900 dark:text-white">custom web development</strong>, <strong class="text-gray-900 dark:text-white">e-commerce platform development</strong>, <strong class="text-gray-900 dark:text-white">CMS development</strong>, and <strong class="text-gray-900 dark:text-white">web application architecture</strong>.
                    </p>
                    
                    <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                        I believe in the power of <strong class="text-gray-900 dark:text-white">clean, maintainable code</strong>, <strong class="text-gray-900 dark:text-white">thoughtful UI/UX design</strong>, and <strong class="text-gray-900 dark:text-white">user-centric web development</strong>. Every <strong class="text-gray-900 dark:text-white">web development project</strong> is an opportunity to create something meaningful that not only meets business objectives but also delivers exceptional user experiences. Whether it's a <strong class="text-blue-600 dark:text-blue-400">custom Laravel application</strong>, <strong class="text-purple-600 dark:text-purple-400">PHP-based web solution</strong>, <strong class="text-cyan-600 dark:text-cyan-400">WordPress website development</strong>, or <strong class="text-green-600 dark:text-green-400">progressive web applications</strong>, I ensure the highest quality standards, optimal performance, security best practices, and scalable architecture.
                    </p>
                    
                    <div class="mt-8 p-6 bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-gray-800 dark:to-gray-900 border border-blue-200 dark:border-blue-800 rounded-xl">
                        <h4 class="font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                            <i class="fas fa-lightbulb text-yellow-500 mr-2"></i> My Development Philosophy
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 italic mb-3">
                            "Great software is not just about writing code; it's about solving real business problems, understanding user needs, and creating web experiences that make a difference. As a <strong class="text-gray-900 dark:text-white">professional web developer</strong>, I combine technical excellence with creative problem-solving to deliver <strong class="text-blue-600 dark:text-blue-400">high-performance web applications</strong> that drive business growth."
                        </p>
                        <div class="mt-4 pt-4 border-t border-blue-200 dark:border-blue-700">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                <div class="flex items-center text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-check-circle text-green-500 mr-2" aria-hidden="true"></i>
                                    <span>Clean & Maintainable Code</span>
                                </div>
                                <div class="flex items-center text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-check-circle text-green-500 mr-2" aria-hidden="true"></i>
                                    <span>Performance Optimization</span>
                                </div>
                                <div class="flex items-center text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-check-circle text-green-500 mr-2" aria-hidden="true"></i>
                                    <span>Security Best Practices</span>
                                </div>
                                <div class="flex items-center text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-check-circle text-green-500 mr-2" aria-hidden="true"></i>
                                    <span>User-Focused Design</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Skills & Expertise --}}
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 text-indigo-600 dark:text-indigo-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-star mr-2"></i> Expertise
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Technical <span class="bg-gradient-to-r from-indigo-500 to-purple-500 bg-clip-text text-transparent">Skills</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                A comprehensive set of skills developed through years of hands-on experience
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $skillCategories = [
                    [
                        'title' => 'Backend Development',
                        'icon' => '⚙️',
                        'color' => 'from-blue-500 to-cyan-500',
                        'skills' => [
                            ['name' => 'Laravel', 'level' => 95],
                            ['name' => 'PHP', 'level' => 90],
                            ['name' => 'MySQL', 'level' => 88],
                            ['name' => 'REST API', 'level' => 92],
                            ['name' => 'Redis', 'level' => 85],
                        ]
                    ],
                    [
                        'title' => 'Frontend Development',
                        'icon' => '🎨',
                        'color' => 'from-purple-500 to-pink-500',
                        'skills' => [
                            ['name' => 'JavaScript', 'level' => 88],
                            ['name' => 'Vue.js', 'level' => 85],
                            ['name' => 'React', 'level' => 80],
                            ['name' => 'Tailwind CSS', 'level' => 90],
                            ['name' => 'TypeScript', 'level' => 75],
                        ]
                    ],
                    [
                        'title' => 'Tools & DevOps',
                        'icon' => '🔧',
                        'color' => 'from-green-500 to-teal-500',
                        'skills' => [
                            ['name' => 'Git', 'level' => 92],
                            ['name' => 'Docker', 'level' => 78],
                            ['name' => 'AWS', 'level' => 75],
                            ['name' => 'Nginx', 'level' => 82],
                            ['name' => 'CI/CD', 'level' => 80],
                        ]
                    ]
                ];
            @endphp
            
            @foreach($skillCategories as $index => $category)
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
                 data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
                <div class="flex items-center mb-6">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $category['color'] }} flex items-center justify-center text-2xl mr-4">
                        {{ $category['icon'] }}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $category['title'] }}</h3>
                </div>
                
                <div class="space-y-4">
                    @foreach($category['skills'] as $skill)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $skill['name'] }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-500">{{ $skill['level'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full bg-gradient-to-r {{ $category['color'] }}" 
                                 style="width: {{ $skill['level'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Timeline Section --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-orange-100 to-red-100 dark:from-orange-900/30 dark:to-red-900/30 text-orange-600 dark:text-orange-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-history mr-2"></i> Journey Timeline
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                My <span class="bg-gradient-to-r from-orange-500 to-red-500 bg-clip-text text-transparent">Professional</span> Path
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                A journey through my professional experience in web development, from learning the fundamentals to mastering Laravel, PHP, WordPress, and modern web technologies.
            </p>
        </div>
        
        <div class="relative" data-animate="fade-in-up" style="animation-delay: 0.2s;">
            <!-- Timeline Line -->
            <div class="hidden md:block absolute left-8 md:left-1/2 transform md:-translate-x-1/2 h-full w-1 bg-gradient-to-b from-blue-500 via-purple-500 to-pink-500"></div>
            
            <div class="space-y-8 md:space-y-12">
                @php
                    $timeline = [
                        [
                            'year' => '2023 - Present',
                            'title' => 'Senior Full-Stack Web Developer',
                            'company' => 'Professional Web Development Services',
                            'description' => 'Leading development of enterprise-level web applications using Laravel framework, PHP backend development, and modern frontend technologies. Specializing in custom web application development, API integration, database architecture, and scalable web solutions. Delivering high-performance, secure, and maintainable web applications for businesses worldwide.',
                            'type' => 'experience',
                            'icon_class' => 'fas fa-code',
                            'color' => 'blue'
                        ],
                        [
                            'year' => '2020 - 2023',
                            'title' => 'Full-Stack Web Developer',
                            'company' => 'Web Development Agency',
                            'description' => 'Developed and maintained multiple client projects including e-commerce platforms, custom web applications, WordPress websites, and Laravel-based solutions. Focused on responsive web design, performance optimization, and delivering exceptional user experiences. Worked with technologies including Laravel, PHP, MySQL, JavaScript, Vue.js, and modern CSS frameworks.',
                            'type' => 'experience',
                            'icon_class' => 'fas fa-laptop-code',
                            'color' => 'purple'
                        ],
                        [
                            'year' => '2018 - 2020',
                            'title' => 'Web Development Education & Certification',
                            'company' => 'Computer Science & Software Engineering',
                            'description' => 'Specialized in web development, software engineering, and modern programming paradigms. Gained in-depth knowledge of Laravel framework, PHP programming, database management, frontend development, and web application architecture. Completed certifications in full-stack web development, responsive design, and modern web technologies.',
                            'type' => 'education',
                            'icon_class' => 'fas fa-graduation-cap',
                            'color' => 'green'
                        ],
                        [
                            'year' => '2016 - 2018',
                            'title' => 'Freelance Web Developer',
                            'company' => 'Independent Web Development Projects',
                            'description' => 'Started building custom websites and web applications for local businesses while learning modern web technologies. Gained hands-on experience in HTML, CSS, JavaScript, PHP development, and WordPress customization. Developed expertise in responsive web design, user experience optimization, and client-focused web development solutions.',
                            'type' => 'experience',
                            'icon_class' => 'fas fa-rocket',
                            'color' => 'yellow'
                        ]
                    ];
                @endphp
                
                @foreach($timeline as $index => $item)
                <div class="relative flex flex-col md:flex-row items-center {{ $index % 2 === 0 ? 'md:flex-row-reverse' : '' }}">
                    {{-- Content --}}
                    <div class="md:w-1/2 {{ $index % 2 === 0 ? 'md:pr-12 md:text-right' : 'md:pl-12' }}">
                        <div class="bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center mb-4 {{ $index % 2 === 0 ? 'md:justify-end' : '' }}">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-{{ $item['color'] }}-500 to-{{ $item['color'] }}-600 flex items-center justify-center text-white mr-4">
                                    <i class="{{ $item['icon_class'] ?? 'fas fa-briefcase' }}" aria-hidden="true"></i>
                                </div>
                                <div class="{{ $index % 2 === 0 ? 'md:text-right' : '' }}">
                                    <span class="inline-block px-3 py-1 bg-gradient-to-r from-{{ $item['color'] }}-500/10 to-{{ $item['color'] }}-600/10 border border-{{ $item['color'] }}-500/20 rounded-full text-sm text-{{ $item['color'] }}-600 dark:text-{{ $item['color'] }}-400 mb-1">
                                        {{ $item['year'] }}
                                    </span>
                                    <h4 class="font-bold text-gray-900 dark:text-white">{{ $item['title'] }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item['company'] }}</p>
                                </div>
                            </div>
                            <p class="text-gray-600 dark:text-gray-400">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    </div>
                    
                    {{-- Timeline Dot --}}
                    <div class="absolute left-8 md:left-1/2 transform md:-translate-x-1/2 w-6 h-6 rounded-full bg-gradient-to-br from-{{ $item['color'] }}-500 to-{{ $item['color'] }}-600 border-4 border-white dark:border-gray-900 z-10"></div>
                    
                    {{-- Empty Space --}}
                    <div class="md:w-1/2 {{ $index % 2 === 0 ? 'md:pl-12' : 'md:pr-12' }}"></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Philosophy & Values --}}
<section class="py-20 bg-gradient-to-br from-gray-900 via-purple-900 to-black text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-heart mr-2"></i> My Values
            </span>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                Development <span class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">Philosophy</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                My core principles and approach to web development that guide every project. A philosophy built on clean code, user-centric design, continuous learning, and delivering exceptional web development solutions using Laravel, PHP, WordPress, and modern technologies.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $values = [
                    [
                        'title' => 'Clean & Maintainable Code',
                        'description' => 'Writing clean, maintainable, readable, and efficient code that stands the test of time. Following Laravel best practices, PHP coding standards, and modern web development principles. Code that is well-documented, properly structured, follows DRY (Don\'t Repeat Yourself) principles, and is easy for teams to understand and extend. Implementing design patterns, SOLID principles, and writing testable code for robust web applications.',
                        'icon_class' => 'fas fa-code',
                        'color' => 'from-blue-500 to-cyan-500',
                        'keywords' => ['Laravel Best Practices', 'PHP Coding Standards', 'Clean Architecture', 'Code Documentation', 'SOLID Principles']
                    ],
                    [
                        'title' => 'User-Centered Development',
                        'description' => 'Creating web experiences that prioritize user needs and deliver exceptional value. Focusing on responsive web design, intuitive user interfaces, fast loading times, and seamless user experiences across all devices. Understanding user behavior, implementing UX best practices, and ensuring accessibility. Every Laravel application, PHP website, or WordPress site is built with the end-user in mind, resulting in higher engagement and conversion rates.',
                        'icon_class' => 'fas fa-users',
                        'color' => 'from-purple-500 to-pink-500',
                        'keywords' => ['Responsive Design', 'UX Best Practices', 'User Experience', 'Accessibility', 'Performance Optimization']
                    ],
                    [
                        'title' => 'Continuous Learning & Innovation',
                        'description' => 'Staying updated with the latest web development technologies, Laravel framework updates, PHP advancements, WordPress innovations, and industry best practices. Embracing new tools, frameworks, and methodologies to deliver cutting-edge web solutions. Continuously improving skills in full-stack development, API development, modern JavaScript frameworks, cloud technologies, and emerging web technologies to provide clients with the most effective solutions.',
                        'icon_class' => 'fas fa-graduation-cap',
                        'color' => 'from-green-500 to-teal-500',
                        'keywords' => ['Latest Technologies', 'Framework Updates', 'Industry Best Practices', 'Modern Tools', 'Innovation']
                    ]
                ];
            @endphp
            
            @foreach($values as $index => $value)
            <article class="bg-gradient-to-br from-white/5 to-white/0 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:border-white/20 transition-all duration-300 transform hover:-translate-y-2"
                     data-animate="fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br {{ $value['color'] }} flex items-center justify-center mx-auto mb-6">
                    <i class="{{ $value['icon_class'] ?? 'fas fa-check-circle' }} text-3xl text-white" aria-hidden="true"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-center">{{ $value['title'] }}</h3>
                <p class="text-gray-300 leading-relaxed mb-6">
                    {{ $value['description'] }}
                </p>
                
                @if(isset($value['keywords']) && count($value['keywords']) > 0)
                <div class="mt-6 pt-6 border-t border-white/10">
                    <h4 class="text-sm font-semibold text-gray-400 mb-3 uppercase tracking-wide text-center">Key Focus Areas:</h4>
                    <div class="flex flex-wrap justify-center gap-2">
                        @foreach($value['keywords'] as $keyword)
                        <span class="px-3 py-1 bg-white/5 border border-white/10 rounded-full text-xs text-gray-300">
                            {{ $keyword }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Fun Facts --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-pink-100 to-rose-100 dark:from-pink-900/30 dark:to-rose-900/30 text-pink-600 dark:text-pink-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-smile mr-2"></i> Beyond Code
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Personal <span class="bg-gradient-to-r from-pink-500 to-rose-500 bg-clip-text text-transparent">Interests</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @php
                $interests = [
                    ['icon' => '🎸', 'title' => 'Music', 'description' => 'Playing guitar & exploring new sounds'],
                    ['icon' => '📚', 'title' => 'Reading', 'description' => 'Tech books & Sci-Fi novels'],
                    ['icon' => '✈️', 'title' => 'Travel', 'description' => 'Exploring new cultures & places'],
                    ['icon' => '🎮', 'title' => 'Gaming', 'description' => 'Strategy & RPG games'],
                    ['icon' => '🏋️', 'title' => 'Fitness', 'description' => 'Gym workouts & outdoor activities'],
                    ['icon' => '🍳', 'title' => 'Cooking', 'description' => 'Experimenting with new recipes'],
                    ['icon' => '🎨', 'title' => 'Design', 'description' => 'UI/UX & graphic design'],
                    ['icon' => '🤖', 'title' => 'AI', 'description' => 'Exploring AI & machine learning'],
                ];
            @endphp
            
            @foreach($interests as $index => $interest)
            <div class="bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-xl p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
                 data-animate="fade-in-up" style="animation-delay: {{ $index * 0.05 }}s;">
                <div class="text-4xl mb-4">{{ $interest['icon'] }}</div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-2">{{ $interest['title'] }}</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $interest['description'] }}</p>
            </div>
            @endforeach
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
    <div class="absolute top-10 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">&lt;/&gt;</div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 2s;">{ }</div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-animate="fade-in-up">
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
            Let's Create Something Amazing Together
        </h2>
        
        <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto">
            Whether you need <strong class="text-white">Laravel development</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">custom web applications</strong>, <strong class="text-white">responsive web design</strong>, or <strong class="text-white">e-commerce solutions</strong>, I'm here to help bring your vision to life. Let's discuss your project and create something exceptional.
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
                <strong class="text-white">Expert Full-Stack Web Developer</strong> specializing in <strong class="text-white">Laravel framework</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress customization</strong>, <strong class="text-white">responsive web design</strong>, <strong class="text-white">custom web applications</strong>, and <strong class="text-white">full-stack web development</strong>. Get professional web development services with modern technologies, clean code, and exceptional results.
            </p>
        </div>
        
        <div class="mt-10 text-gray-300 text-sm flex flex-wrap justify-center gap-6">
            <p><i class="fas fa-bolt text-yellow-400 mr-2" aria-hidden="true"></i> Fast response time</p>
            <p><i class="fas fa-handshake text-green-400 mr-2" aria-hidden="true"></i> Collaborative approach</p>
            <p><i class="fas fa-trophy text-blue-400 mr-2" aria-hidden="true"></i> Quality guaranteed</p>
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
    });
</script>
@endsection