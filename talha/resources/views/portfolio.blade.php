@extends('layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="bg-gradient-to-br from-purple-600 via-pink-600 to-red-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">My Portfolio</h1>
            <p class="text-xl text-purple-100 max-w-3xl mx-auto">
                Showcasing my best web design and development projects
            </p>
        </div>
    </div>
</section>

{{-- Portfolio Grid --}}
<section class="py-16 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $projects = [
                    [
                        'title' => 'E-Commerce Website',
                        'description' => 'Full-featured e-commerce platform built with Laravel',
                        'image' => '🛒',
                        'tags' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap'],
                        'color' => 'blue'
                    ],
                    [
                        'title' => 'Business Portfolio',
                        'description' => 'Modern and responsive portfolio website',
                        'image' => '💼',
                        'tags' => ['HTML', 'CSS', 'JavaScript', 'Responsive'],
                        'color' => 'purple'
                    ],
                    [
                        'title' => 'SaaS Application',
                        'description' => 'Cloud-based software solution',
                        'image' => '☁️',
                        'tags' => ['Laravel', 'Vue.js', 'API', 'AWS'],
                        'color' => 'green'
                    ],
                    [
                        'title' => 'Blog Platform',
                        'description' => 'Content management system with admin panel',
                        'image' => '📝',
                        'tags' => ['Laravel', 'MySQL', 'Admin Panel'],
                        'color' => 'pink'
                    ],
                    [
                        'title' => 'Restaurant Website',
                        'description' => 'Beautiful restaurant website with online ordering',
                        'image' => '🍽️',
                        'tags' => ['WordPress', 'PHP', 'WooCommerce'],
                        'color' => 'orange'
                    ],
                    [
                        'title' => 'Dashboard Application',
                        'description' => 'Analytics dashboard with real-time data',
                        'image' => '📊',
                        'tags' => ['Laravel', 'React', 'Chart.js', 'API'],
                        'color' => 'indigo'
                    ],
                ];
            @endphp
            
            @foreach($projects as $project)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="bg-gradient-to-br from-{{ $project['color'] }}-400 to-{{ $project['color'] }}-600 h-48 flex items-center justify-center text-6xl">
                    {{ $project['image'] }}
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $project['title'] }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $project['description'] }}</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($project['tags'] as $tag)
                        <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-full">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                    <a href="#" class="inline-flex items-center text-{{ $project['color'] }}-600 hover:text-{{ $project['color'] }}-700 font-semibold">
                        View Project
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">50+</div>
                <div class="text-gray-600 dark:text-gray-400">Projects Completed</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">30+</div>
                <div class="text-gray-600 dark:text-gray-400">Happy Clients</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">5+</div>
                <div class="text-gray-600 dark:text-gray-400">Years Experience</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-yellow-600 mb-2">100%</div>
                <div class="text-gray-600 dark:text-gray-400">Client Satisfaction</div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-16 bg-gradient-to-r from-purple-600 to-pink-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Have a Project in Mind?</h2>
        <p class="text-xl mb-8 text-purple-100">Let's work together to create something amazing</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-purple-50 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
            Start Your Project
        </a>
    </div>
</section>
@endsection

