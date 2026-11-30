<?php

namespace App\Http\Controllers;

use App\Services\Seo\RobotsService;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function index(RobotsService $robotsService): Response
    {
        $content = $robotsService->generate();

        // Remove existing sitemap declarations.
        $content = preg_replace(
            '/^[ \t]*Sitemap:[^\r\n]*(?:\r\n|\r|\n|$)/im',
            '',
            $content
        );

        // Add the new sitemap index.
        $content = rtrim($content)
            . "\n\nSitemap: "
            . route('sitemap')
            . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}