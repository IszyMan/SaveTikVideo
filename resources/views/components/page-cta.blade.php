@php
    $currentLocale = app()->getLocale();

    $localizedRoute = function (
        string $routeName,
        array $parameters = []
    ) use ($currentLocale) {

        if ($currentLocale === 'en') {
            return route($routeName, $parameters);
        }

        return route(
            'localized.' . $routeName,
            array_merge(
                ['locale' => $currentLocale],
                $parameters
            )
        );
    };
@endphp


<section class="page-cta">

    <div class="container">

        <h2>
            {{ __('common.page_cta.title') }}
        </h2>

        <p>
            {{ __('common.page_cta.description') }}
        </p>

        <div class="cta-buttons">

            <a
                href="{{ $localizedRoute('home') }}"
                class="btn-primary"
            >
                {{ __('common.page_cta.home') }}
            </a>

            <a
                href="{{ $localizedRoute('faq') }}"
                class="btn-secondary"
            >
                {{ __('common.page_cta.faq') }}
            </a>

            <a
                href="{{ $localizedRoute('contact') }}"
                class="btn-secondary"
            >
                {{ __('common.page_cta.contact') }}
            </a>

        </div>

    </div>

</section>