<?php

namespace App\Services\Seo;

class RobotsService
{
    public function generate(): string
    {
        return implode("\n", [
            'User-agent: *',
            '',
            'Allow: /',
            '',
            'Disallow: /admin/',
            '',
            'Sitemap: ' . route('sitemap'),
            '',
        ]);
    }
}