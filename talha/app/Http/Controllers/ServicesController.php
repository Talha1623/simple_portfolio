<?php

namespace App\Http\Controllers;

use App\Helpers\SeoHelper;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        $seo = SeoHelper::meta(
            title: 'Professional Web Development Services - Laravel, PHP, WordPress Development',
            description: 'Expert web development services including Laravel development, PHP development, WordPress development, custom web applications, responsive web design, e-commerce solutions, UI/UX design, and SEO optimization. Professional full-stack web developer offering comprehensive web solutions tailored to your business needs.',
            keywords: 'web development services, laravel development services, php development services, wordpress development services, custom web application development, responsive web design services, e-commerce development, ui ux design services, seo optimization services, full-stack web development, web application development, website development services, custom website development, professional web developer, web development company, web design and development services',
            url: url('/services')
        );

        $schema = SeoHelper::schema('Service', [
            '@type' => 'Service',
            'serviceType' => 'Web Design and Development',
            'provider' => [
                '@type' => 'Person',
                'name' => 'Your Name',
            ],
        ]);

        return view('services', compact('seo', 'schema'));
    }
}

