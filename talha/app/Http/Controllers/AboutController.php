<?php

namespace App\Http\Controllers;

use App\Helpers\SeoHelper;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $seo = SeoHelper::meta(
            title: 'About Me - Full-Stack Web Developer | Laravel & PHP Expert',
            description: 'Passionate Full-Stack Developer specializing in creating beautiful, functional, and scalable web applications. Expert in Laravel development, PHP development, WordPress development, responsive web design, and custom web application development. Learn about my journey in web development.',
            keywords: 'about web developer, full-stack developer, laravel developer bio, php developer experience, web designer portfolio, laravel development expert, php development specialist, wordpress developer, custom web application developer, responsive web design expert',
            url: url('/about')
        );

        $schema = SeoHelper::schema('Person', [
            'name' => 'Your Name',
            'jobTitle' => 'Web Designer & Developer',
            'description' => 'Professional Web Designer and Developer with expertise in Laravel, PHP, and modern web technologies.',
        ]);

        return view('about', compact('seo', 'schema'));
    }
}

