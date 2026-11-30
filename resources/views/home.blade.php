@extends('layouts.app')

@php
    $locale = app()->getLocale();
    $platform = $pagePlatform ?? 'universal';
    $isHomepage = $platform === 'universal';

    $pageTitle = $isHomepage
        ? __('home.title')
        : __("downloader.pages.{$platform}.title");

    $pageDescription = $isHomepage
        ? __('home.description')
        : __("downloader.pages.{$platform}.description");

    $inputPlaceholder = $isHomepage
        ? __('home.input_placeholder')
        : __("downloader.input.{$platform}");

    $canonicalRoute = $isHomepage ? 'home' : "{$platform}.downloader";

    $canonical = $locale === 'en'
        ? route($canonicalRoute)
        : route('localized.' . $canonicalRoute, ['locale' => $locale]);
@endphp

@section('title', $isHomepage ? __('home.meta_title') : $pageTitle)
@section('meta_description', $isHomepage ? __('home.meta_description') : $pageDescription)
@section('keywords', __('home.keywords'))
@section('canonical', $canonical)

@section('content')
    @include('downloader.content')
@endsection