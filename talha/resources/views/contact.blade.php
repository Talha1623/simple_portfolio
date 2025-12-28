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
    <div class="absolute top-20 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">
        <i class="fas fa-envelope text-white" aria-hidden="true"></i>
    </div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 1s;">
        <i class="fas fa-comments text-white" aria-hidden="true"></i>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm border border-blue-500/30 rounded-full text-sm font-semibold mb-6">
                <i class="fas fa-envelope mr-2" aria-hidden="true"></i> Professional Web Development Services
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Let's <span class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">
                    Collaborate
                </span> - Contact Web Developer
            </h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Ready to start your next <strong>web development project</strong>? Get in touch with a professional <strong>Full-Stack Web Developer</strong> specializing in <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, <strong>custom web applications</strong>, <strong>responsive web design</strong>, and <strong>e-commerce solutions</strong>. Let's discuss how we can bring your vision to life with exceptional web development services.
            </p>
        </div>
    </div>
</section>

{{-- Contact Content --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
            {{-- Contact Information --}}
            <div class="order-2 lg:order-1" data-animate="fade-in-up">
                <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-cyan-100 dark:from-blue-900/30 dark:to-cyan-900/30 text-blue-600 dark:text-blue-400 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-info-circle mr-2" aria-hidden="true"></i> Contact Information
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">
                    Get In Touch - <span class="bg-gradient-to-r from-blue-500 to-cyan-500 bg-clip-text text-transparent">Contact Web Developer</span>
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-8">
                    Reach out for <strong>web development services</strong>, <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, <strong>custom web applications</strong>, or <strong>responsive web design</strong> projects. I'm here to help bring your ideas to life with professional web development solutions.
                </p>
                
                <div class="space-y-8">
                    {{-- Email --}}
                    <div class="group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="flex items-start">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-xl text-white mr-4">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Email Address</h3>
                                <a href="mailto:socialit470@gmail.com" 
                                   class="text-lg text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                    socialit470@gmail.com
                                </a>
                                <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                                    Send me an email for <strong>web development services</strong>, <strong>Laravel development</strong>, <strong>PHP development</strong>, or <strong>WordPress development</strong> inquiries. I'll respond within 24 hours.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Phone --}}
                    <div class="group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="flex items-start">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-teal-500 flex items-center justify-center text-xl text-white mr-4">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Phone Number</h3>
                                <a href="tel:+923329911276" 
                                   class="text-lg text-gray-600 dark:text-gray-400 hover:text-green-600 dark:hover:text-green-400 transition-colors">
                                    +92 332 9911276
                                </a>
                                <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                                    Call or WhatsApp for immediate response. Available for <strong>web development consultations</strong> and project discussions.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- WhatsApp --}}
                    <div class="group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="flex items-start">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center text-xl text-white mr-4">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white mb-1">WhatsApp</h3>
                                <a href="https://wa.me/923329911276" target="_blank"
                                   class="text-lg text-gray-600 dark:text-gray-400 hover:text-green-600 dark:hover:text-green-400 transition-colors">
                                    +92 332 9911276
                                </a>
                                <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                                    Quick communication via WhatsApp for <strong>web development services</strong> and project inquiries.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Location --}}
                    <div class="group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="flex items-start">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-xl text-white mr-4">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Location</h3>
                                <p class="text-lg text-gray-600 dark:text-gray-400">
                                    Peshawar University Town, Pakistan
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                                    Based in Peshawar, Pakistan. Available for <strong>remote web development work</strong> worldwide, serving clients globally with <strong>Laravel development</strong>, <strong>PHP development</strong>, and <strong>WordPress development</strong> services.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Social Media --}}
                <div class="mt-12">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Connect With Me</h3>
                    <div class="flex flex-wrap gap-4">
                        @php
                            $socialLinks = [
                                ['platform' => 'LinkedIn', 'icon' => 'fab fa-linkedin', 'color' => 'from-blue-600 to-blue-700', 'url' => '#'],
                                ['platform' => 'GitHub', 'icon' => 'fab fa-github', 'color' => 'from-gray-800 to-gray-900', 'url' => '#'],
                                ['platform' => 'Twitter', 'icon' => 'fab fa-twitter', 'color' => 'from-blue-400 to-cyan-500', 'url' => '#'],
                                ['platform' => 'Instagram', 'icon' => 'fab fa-instagram', 'color' => 'from-pink-500 to-rose-500', 'url' => '#'],
                                ['platform' => 'Facebook', 'icon' => 'fab fa-facebook', 'color' => 'from-blue-600 to-blue-800', 'url' => '#'],
                                ['platform' => 'Dribbble', 'icon' => 'fab fa-dribbble', 'color' => 'from-pink-600 to-purple-600', 'url' => '#'],
                            ];
                        @endphp
                        
                        @foreach($socialLinks as $social)
                        <a href="{{ $social['url'] }}" 
                           class="group relative p-4 rounded-xl bg-gradient-to-br {{ $social['color'] }} text-white hover:shadow-lg hover:shadow-gray-500/30 transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center space-x-3">
                                <i class="{{ $social['icon'] }} text-xl"></i>
                                <span class="font-medium">{{ $social['platform'] }}</span>
                            </div>
                            <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 rounded-xl transition-opacity duration-300"></div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            
            {{-- Contact Form --}}
            <div class="order-1 lg:order-2" data-animate="fade-in-up" style="animation-delay: 0.2s;">
                <div class="bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-xl p-8">
                    <span class="inline-block px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 text-purple-600 dark:text-purple-400 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-paper-plane mr-2"></i> Send Message
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">
                        Project <span class="bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">Inquiry</span>
                    </h2>
                    
                    {{-- Success Message --}}
                    @if(session('success'))
                    <div class="mb-6 p-4 bg-gradient-to-r from-green-500/20 to-emerald-500/20 backdrop-blur-sm border border-green-500/30 rounded-xl text-green-600 dark:text-green-400">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                    @endif
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        {{-- Name & Email --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Your Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       required
                                       class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-300"
                                       placeholder="John Doe">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required
                                       class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-300"
                                       placeholder="john@example.com">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        {{-- Project Type --}}
                        <div>
                            <label for="project_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Project Type
                            </label>
                            <select id="project_type"
                                    name="project_type"
                                    class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-300">
                                <option value="" class="dark:bg-gray-800">Select project type</option>
                                <option value="web-design" class="dark:bg-gray-800">Web Design</option>
                                <option value="web-development" class="dark:bg-gray-800">Web Development</option>
                                <option value="e-commerce" class="dark:bg-gray-800">E-commerce</option>
                                <option value="laravel-app" class="dark:bg-gray-800">Laravel Application</option>
                                <option value="wordpress" class="dark:bg-gray-800">WordPress</option>
                                <option value="consultation" class="dark:bg-gray-800">Consultation</option>
                                <option value="other" class="dark:bg-gray-800">Other</option>
                            </select>
                        </div>
                        
                        {{-- Budget --}}
                        <div>
                            <label for="budget" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Estimated Budget
                            </label>
                            <select id="budget"
                                    name="budget"
                                    class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-300">
                                <option value="" class="dark:bg-gray-800">Select budget range</option>
                                <option value="under-1000" class="dark:bg-gray-800">Under $1,000</option>
                                <option value="1000-3000" class="dark:bg-gray-800">$1,000 - $3,000</option>
                                <option value="3000-5000" class="dark:bg-gray-800">$3,000 - $5,000</option>
                                <option value="5000-10000" class="dark:bg-gray-800">$5,000 - $10,000</option>
                                <option value="over-10000" class="dark:bg-gray-800">Over $10,000</option>
                                <option value="not-sure" class="dark:bg-gray-800">Not Sure</option>
                            </select>
                        </div>
                        
                        {{-- Timeline --}}
                        <div>
                            <label for="timeline" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Project Timeline
                            </label>
                            <select id="timeline"
                                    name="timeline"
                                    class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-300">
                                <option value="" class="dark:bg-gray-800">Select timeline</option>
                                <option value="asap" class="dark:bg-gray-800">ASAP</option>
                                <option value="1-month" class="dark:bg-gray-800">1 Month</option>
                                <option value="1-3-months" class="dark:bg-gray-800">1-3 Months</option>
                                <option value="3-6-months" class="dark:bg-gray-800">3-6 Months</option>
                                <option value="flexible" class="dark:bg-gray-800">Flexible</option>
                                <option value="flexible" class="dark:bg-gray-800">Others</option>
                            </select>
                        </div>
                        
                        {{-- Message --}}
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Project Details <span class="text-red-500">*</span>
                            </label>
                            <textarea id="message" 
                                      name="message" 
                                      required
                                      rows="6"
                                      class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white resize-none transition-all duration-300"
                                      placeholder="Tell me about your project, goals, and any specific requirements..."></textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        {{-- Submit Button --}}
                        <button type="submit" 
                                class="w-full group relative px-6 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                            <span class="relative z-10 flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-2 group-hover:rotate-12 transition-transform"></i>
                                Send Message
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 opacity-0 group-hover:opacity-100 rounded-lg transition-opacity duration-300"></div>
                        </button>
                    </form>
                    
                    {{-- Response Time --}}
                    <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-blue-500 dark:text-blue-400 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Fast Response</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Typically respond within 24 hours</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ Section --}}
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-cyan-100 to-blue-100 dark:from-cyan-900/30 dark:to-blue-900/30 text-cyan-600 dark:text-cyan-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-question-circle mr-2" aria-hidden="true"></i> Frequently Asked Questions
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Common <span class="bg-gradient-to-r from-cyan-500 to-blue-500 bg-clip-text text-transparent">Questions</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                Find answers to frequently asked questions about <strong>web development services</strong>, <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, and working with a professional Full-Stack Web Developer.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-animate="fade-in-up" style="animation-delay: 0.2s;">
            @php
                $faqs = [
                    [
                        'question' => 'What is your typical response time for web development inquiries?',
                        'answer' => 'I typically respond to all <strong>web development service</strong> inquiries within 24 hours during business days. For urgent matters related to <strong>Laravel development</strong>, <strong>PHP development</strong>, or <strong>WordPress development</strong> projects, please use the phone number or WhatsApp provided for immediate communication.'
                    ],
                    [
                        'question' => 'Do you offer free consultations for web development projects?',
                        'answer' => 'Yes, I offer a free 30-minute consultation to discuss your <strong>web development project</strong> requirements, whether it\'s <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, <strong>custom web applications</strong>, or <strong>responsive web design</strong>. This helps determine if we\'re a good fit and allows me to provide initial recommendations.'
                    ],
                    [
                        'question' => 'What information should I include in my web development project inquiry?',
                        'answer' => 'Please include details about your project goals, target audience, timeline, budget, preferred technologies (<strong>Laravel</strong>, <strong>PHP</strong>, <strong>WordPress</strong>), specific features, functionality requirements, and any existing systems that need integration. The more details you provide, the better I can understand your <strong>web development</strong> needs.'
                    ],
                    [
                        'question' => 'Do you work with clients outside Pakistan for web development projects?',
                        'answer' => 'Absolutely! I work with clients worldwide remotely for <strong>web development services</strong>, <strong>Laravel development</strong>, <strong>PHP development</strong>, and <strong>WordPress development</strong> projects. Based in Peshawar, Pakistan, I serve clients globally. Timezone differences are not an issue with proper communication planning and regular project updates.'
                    ],
                    [
                        'question' => 'What is your typical web development project process?',
                        'answer' => 'My <strong>web development process</strong> includes discovery and consultation, planning and strategy, design and prototyping, development (using <strong>Laravel framework</strong>, <strong>PHP</strong>, or <strong>WordPress</strong>), testing and quality assurance, and launch with ongoing support. Each phase includes client feedback and approval, ensuring transparency throughout your <strong>custom web application</strong> or website development project.'
                    ],
                    [
                        'question' => 'Do you provide ongoing website maintenance and support?',
                        'answer' => 'Yes, I offer comprehensive <strong>website maintenance</strong> plans that include regular updates, security monitoring, backups, performance optimization, bug fixes, and technical support. This ensures your <strong>Laravel application</strong>, <strong>PHP website</strong>, or <strong>WordPress site</strong> remains secure, updated, and performing optimally. Maintenance plans are customizable based on your needs.'
                    ],
                    [
                        'question' => 'What web development technologies do you specialize in?',
                        'answer' => 'I specialize in <strong>Laravel framework development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, Vue.js, React, JavaScript, MySQL, PostgreSQL, Docker, AWS, and modern web development tools. My expertise covers <strong>full-stack web development</strong>, <strong>responsive web design</strong>, <strong>custom web applications</strong>, API development, and <strong>e-commerce solutions</strong>.'
                    ],
                    [
                        'question' => 'Can you help with both new web development projects and existing website improvements?',
                        'answer' => 'Yes, I work on both new <strong>web development projects</strong> from scratch and improvements to existing websites. Whether you need a new <strong>Laravel application</strong>, <strong>WordPress development</strong>, or want to enhance an existing <strong>PHP website</strong>, I can help. I also provide website redesigns, performance optimization, security hardening, and feature additions to existing platforms.'
                    ]
                ];
            @endphp
            
            @foreach($faqs as $index => $faq)
            <div class="group bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white mr-4 mt-1">
                        <i class="fas fa-question" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 dark:text-white mb-2" itemprop="name">{{ $faq['question'] }}</h4>
                        <div class="text-gray-600 dark:text-gray-400" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <div itemprop="text">{!! $faq['answer'] !!}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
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

{{-- Map & Location --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-animate="fade-in-up">
            <span class="inline-block px-4 py-2 bg-gradient-to-r from-green-100 to-teal-100 dark:from-green-900/30 dark:to-teal-900/30 text-green-600 dark:text-green-400 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-map-marked-alt mr-2" aria-hidden="true"></i> Location & Service Area
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                My <span class="bg-gradient-to-r from-green-500 to-teal-500 bg-clip-text text-transparent">Location</span> - Peshawar, Pakistan
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                Based in <strong>Peshawar University Town, Pakistan</strong>, but available for <strong>remote web development work</strong> worldwide. Serving clients globally with <strong>Laravel development</strong>, <strong>PHP development</strong>, <strong>WordPress development</strong>, and <strong>custom web applications</strong>.
            </p>
        </div>
        
        <div class="rounded-2xl overflow-hidden shadow-2xl" data-animate="fade-in-up" style="animation-delay: 0.2s;">
            <!-- Map Placeholder - You can integrate Google Maps here -->
            <div class="bg-gradient-to-br from-blue-500 to-purple-600 h-96 flex items-center justify-center text-white">
                <div class="text-center">
                    <i class="fas fa-map-marker-alt text-6xl mb-4" aria-hidden="true"></i>
                    <h3 class="text-2xl font-bold mb-2">Peshawar University Town, Pakistan</h3>
                    <p class="text-lg">Professional Web Developer - Serving Clients Worldwide</p>
                </div>
            </div>
            
            {{-- Map Overlay Info --}}
            <div class="bg-white dark:bg-gray-800 p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-white text-xl mx-auto mb-3">
                            <i class="fas fa-clock" aria-hidden="true"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white mb-1">Business Hours</h4>
                        <p class="text-gray-600 dark:text-gray-400">Mon - Fri: 9AM - 6PM</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">PKT Timezone (GMT+5)</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-xl mx-auto mb-3">
                            <i class="fas fa-globe" aria-hidden="true"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white mb-1">Service Area</h4>
                        <p class="text-gray-600 dark:text-gray-400">Worldwide Remote</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500"><strong>Web Development Services</strong> Globally</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-teal-500 rounded-full flex items-center justify-center text-white text-xl mx-auto mb-3">
                            <i class="fas fa-calendar-check" aria-hidden="true"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white mb-1">Consultations</h4>
                        <p class="text-gray-600 dark:text-gray-400">Available Upon Request</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">Free 30-Min Consultation</p>
                    </div>
                </div>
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
    <div class="absolute top-10 left-10 text-4xl opacity-10 animate-float" style="animation-delay: 0s;">
        <i class="fas fa-envelope text-white" aria-hidden="true"></i>
    </div>
    <div class="absolute bottom-20 right-20 text-5xl opacity-5 animate-float" style="animation-delay: 2s;">
        <i class="fas fa-phone text-white" aria-hidden="true"></i>
    </div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-animate="fade-in-up">
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
            Ready to Start Your Web Development Project?
        </h2>
        
        <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto">
            Don't hesitate to reach out. Whether you need <strong class="text-white">Laravel development</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">custom web applications</strong>, <strong class="text-white">responsive web design</strong>, or <strong class="text-white">e-commerce solutions</strong>, I'm here to answer your questions and help bring your ideas to life with professional web development services.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="mailto:socialit470@gmail.com" 
               class="group px-10 py-4 bg-white text-blue-600 rounded-xl font-bold text-lg hover:shadow-2xl hover:shadow-white/30 transition-all duration-300 transform hover:-translate-y-1"
               aria-label="Email for web development services">
                <span class="flex items-center justify-center gap-3">
                    <i class="fas fa-envelope text-xl group-hover:rotate-12 transition-transform" aria-hidden="true"></i>
                    Email Me Now
                </span>
            </a>
            
            <a href="https://wa.me/923329911276" target="_blank"
               class="group px-10 py-4 bg-white/10 backdrop-blur-sm border-2 border-white/20 text-white rounded-xl font-bold text-lg hover:bg-white/20 hover:border-white/40 transition-all duration-300 transform hover:-translate-y-1"
               aria-label="Contact via WhatsApp">
                <span class="flex items-center justify-center gap-3">
                    <i class="fab fa-whatsapp text-xl group-hover:scale-110 transition-transform" aria-hidden="true"></i>
                    WhatsApp Me
                </span>
            </a>
        </div>
        
        {{-- Additional SEO Content --}}
        <div class="mt-12 pt-8 border-t border-white/10">
            <p class="text-gray-400 text-sm max-w-2xl mx-auto">
                <strong class="text-white">Professional Full-Stack Web Developer</strong> based in <strong class="text-white">Peshawar, Pakistan</strong>, specializing in <strong class="text-white">Laravel framework</strong>, <strong class="text-white">PHP development</strong>, <strong class="text-white">WordPress development</strong>, <strong class="text-white">custom web applications</strong>, <strong class="text-white">responsive web design</strong>, and <strong class="text-white">e-commerce solutions</strong>. Contact me for expert web development services and consultations.
            </p>
        </div>
        
        <div class="mt-10 text-gray-300 text-sm flex flex-wrap justify-center gap-6">
            <p><i class="fas fa-bolt text-yellow-400 mr-2" aria-hidden="true"></i> Quick response guaranteed</p>
            <p><i class="fas fa-lock text-blue-400 mr-2" aria-hidden="true"></i> 100% confidentiality</p>
            <p><i class="fas fa-handshake text-green-400 mr-2" aria-hidden="true"></i> Free consultation</p>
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
        
        // Form enhancement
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
        
        // Social media hover effect
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('mouseenter', function() {
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.add('animate-pulse');
                }
            });
            
            link.addEventListener('mouseleave', function() {
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.remove('animate-pulse');
                }
            });
        });
        
        // Email validation enhancement
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const email = this.value.trim();
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (email && !emailPattern.test(email)) {
                    this.classList.add('border-red-500');
                    this.classList.remove('border-gray-300', 'dark:border-gray-600');
                } else {
                    this.classList.remove('border-red-500');
                    this.classList.add('border-gray-300', 'dark:border-gray-600');
                }
            });
        }
    });
</script>
@endsection