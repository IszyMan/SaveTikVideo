<?php

namespace App\Http\Controllers;


use App\Services\Seo\SchemaService;

class PageController extends Controller
{
    public function __construct(
        private readonly SchemaService $schema,
    ) {}

    public function about()
    {
        return view('pages.about', [
            'schema' => $this->schema->about(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'schema' => $this->schema->contact(),
        ]);
    }

    public function privacy()
    {
        return view('pages.privacy', [
            'schema' => $this->schema->privacy(),
        ]);
    }

    public function terms()
    {
        return view('pages.terms', [
            'schema' => $this->schema->terms(),
        ]);
    }

    public function disclaimer()
    {
        return view('pages.disclaimer', [
            'schema' => $this->schema->disclaimer(),
        ]);
    }

    public function dmca()
    {
        return view('pages.dmca', [
            'schema' => $this->schema->dmca(),
        ]);
    }

    public function faq()
    {
        return view('pages.faq', [
            'schema' => $this->schema->faq(),
        ]);
    }
}