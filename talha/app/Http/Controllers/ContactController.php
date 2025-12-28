<?php

namespace App\Http\Controllers;

use App\Helpers\SeoHelper;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $seo = SeoHelper::meta(
            title: 'Contact Me - Professional Web Developer | Laravel, PHP, WordPress Development',
            description: 'Get in touch with a professional Full-Stack Web Developer specializing in Laravel development, PHP development, WordPress development, custom web applications, responsive web design, and e-commerce solutions. Contact me for web development services, consultations, and project inquiries. Based in Peshawar, Pakistan, serving clients worldwide.',
            keywords: 'contact web developer, hire laravel developer, contact php developer, wordpress developer contact, web development services contact, custom web application developer contact, responsive web design contact, e-commerce developer contact, full-stack developer contact, professional web developer contact, web design services contact, laravel development services contact, php development services contact, wordpress development services contact',
            url: url('/contact')
        );

        $schema = SeoHelper::schema('ContactPage', [
            '@type' => 'ContactPage',
        ]);

        return view('contact', compact('seo', 'schema'));
    }

    public function store(Request $request)
    {
        // Contact form submission logic here
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Here you can add email sending logic
        // Mail::to('your@email.com')->send(new ContactMail($request->all()));

        return back()->with('success', 'Thank you for your message! I will get back to you soon.');
    }
}

