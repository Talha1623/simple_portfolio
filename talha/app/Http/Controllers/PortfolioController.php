<?php

namespace App\Http\Controllers;

use App\Helpers\SeoHelper;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $seo = SeoHelper::meta(
            title: 'Portfolio - Web Design & Development Projects',
            description: 'View my portfolio of web design and development projects. Laravel applications, custom websites, and modern web solutions.',
            keywords: 'web developer portfolio, laravel projects, web design portfolio, php projects, website examples',
            url: url('/portfolio')
        );

        $schema = SeoHelper::schema('ItemList', [
            '@type' => 'ItemList',
            'name' => 'Portfolio Projects',
        ]);

        return view('portfolio', compact('seo', 'schema'));
    }
}

