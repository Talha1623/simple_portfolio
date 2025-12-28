<?php

namespace App\Http\Controllers;

use App\Helpers\SeoHelper;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $seo = SeoHelper::meta(
            title: 'Professional Web Designer & Developer - Web Development Services',
            description: 'Expert Web Designer and Developer specializing in Laravel, PHP, and modern web technologies. Professional web design services, Laravel development, PHP development, WordPress development, and custom web applications. Creating beautiful, responsive, and high-performance websites tailored to your business needs.',
            keywords: 'web designer, web developer, laravel developer, php developer, frontend developer, custom website development, responsive web design, web design services, web development services, laravel development services, php development services, wordpress development, custom web applications, professional web designer, web development company, website design services, web application development',
            url: url('/')
        );

        $schema = SeoHelper::schema('Person', [
            'name' => 'Your Name',
            'jobTitle' => 'Web Designer & Developer',
            'description' => 'Expert Web Designer and Developer specializing in Laravel, PHP, and modern web technologies.',
        ]);

        return view('home', compact('seo', 'schema'));
    }
}

