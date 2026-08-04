<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $seo['title'] ?? config('app.name') }}</title>
        <meta name="description" content="{{ $seo['description'] ?? 'Tienda online' }}">
        <meta name="robots" content="{{ $seo['robots'] ?? 'index,follow' }}">
        <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
        <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
        <meta property="og:title" content="{{ $seo['title'] ?? config('app.name') }}">
        <meta property="og:description" content="{{ $seo['description'] ?? 'Tienda online' }}">
        <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
        <meta property="og:site_name" content="{{ $companySettings['trade_name'] ?? config('app.name') }}">
        <meta property="og:image" content="{{ $seo['image'] ?? url('/') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seo['title'] ?? config('app.name') }}">
        <meta name="twitter:description" content="{{ $seo['description'] ?? 'Tienda online' }}">
        <meta name="twitter:image" content="{{ $seo['image'] ?? url('/') }}">
        @if (! empty($companySettings['favicon_url']))
            <link rel="icon" type="image/png" href="{{ $companySettings['favicon_url'] }}">
        @endif
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
        @php
            $organizationSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $seo['organization']['name'] ?? config('app.name'),
                'legalName' => $seo['organization']['legalName'] ?? null,
                'url' => $seo['organization']['url'] ?? url('/'),
                'logo' => $seo['organization']['logo'] ?? null,
                'email' => $seo['organization']['email'] ?? null,
                'telephone' => $seo['organization']['telephone'] ?? null,
                'sameAs' => $seo['organization']['sameAs'] ?? [],
                'address' => $seo['organization']['address'] ?? null,
                'contactPoint' => $seo['organization']['contactPoint'] ?? null,
            ];

            $breadcrumbSchema = ! empty($seo['breadcrumbs'])
                ? [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => collect($seo['breadcrumbs'])->values()->map(function ($item, $index) {
                        return [
                            '@type' => 'ListItem',
                            'position' => $index + 1,
                            'name' => $item['label'],
                            'item' => $item['url'],
                        ];
                    })->all(),
                ]
                : null;

            $faqSchema = ! empty($seo['faqs'])
                ? [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => collect($seo['faqs'])->map(function ($faq) {
                        return [
                            '@type' => 'Question',
                            'name' => $faq['question'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $faq['answer'],
                            ],
                        ];
                    })->all(),
                ]
                : null;
        @endphp
        <script type="application/ld+json">
            @json($organizationSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)
        </script>
        @if ($breadcrumbSchema)
            <script type="application/ld+json">
                @json($breadcrumbSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)
            </script>
        @endif
        @if ($faqSchema)
            <script type="application/ld+json">
                @json($faqSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)
            </script>
        @endif
        @if (! empty($seo['schema']))
            <script type="application/ld+json">
                @json($seo['schema'], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)
            </script>
        @endif
    </head>
    <body>
        <div class="relative min-h-screen overflow-x-hidden bg-[radial-gradient(circle_at_top,_rgba(251,146,60,0.10),_transparent_28%),linear-gradient(180deg,_#f8fafc,_#f1f5f9_65%,_#ffffff)]">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[36rem] bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.16),_transparent_28%),radial-gradient(circle_at_top_right,_rgba(15,23,42,0.10),_transparent_25%)]"></div>
            <x-store-header />

            <main>
                @if (session('status'))
                    <div class="container-shell pt-6">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="container-shell pt-6">
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <x-breadcrumbs :items="$breadcrumbs ?? ($seo['breadcrumbs'] ?? [])" />

                @yield('content')
            </main>

            <x-store-footer />
            <x-store-compare-bar />
            <x-store-auth-modal />
        </div>
    </body>
</html>
