<?php

namespace App\Helpers;

class SeoHelper
{
    /**
     * Generate SEO meta tags
     */
    public static function meta($title, $description = '', $keywords = '', $image = '', $url = '')
    {
        $siteName = 'Web Design & Development';
        $siteUrl = config('app.url', 'https://webdesignanddevelopment.blog');
        $defaultDescription = 'Professional Web Designer and Developer specializing in Laravel, PHP, and modern web development. Creating beautiful, responsive websites.';
        
        return [
            'title' => $title . ' | ' . $siteName,
            'description' => $description ?: $defaultDescription,
            'keywords' => $keywords ?: 'web designer, web developer, laravel developer, php developer, frontend developer, custom website development, web design india',
            'image' => $image ?: $siteUrl . '/images/og-image.jpg',
            'url' => $url ?: url()->current(),
            'site_name' => $siteName,
            'site_url' => $siteUrl,
        ];
    }

    /**
     * Generate Schema.org structured data
     */
    public static function schema($type = 'Person', $data = [])
    {
        $defaultPersonSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Your Name',
            'jobTitle' => 'Web Designer & Developer',
            'description' => 'Professional Web Designer and Developer',
            'url' => url('/'),
            'sameAs' => [
                // Add your social media links here
            ],
        ];

        return array_merge($defaultPersonSchema, $data);
    }
}

