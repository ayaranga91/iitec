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
        <div class="relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-[26rem] bg-gradient-to-br from-orange-100 via-amber-50 to-stone-50"></div>
            <header class="border-b border-stone-200 bg-white/80 backdrop-blur">
                <div class="container-shell flex items-center justify-between py-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 text-xl font-black uppercase tracking-[0.25em] text-slate-900">
                        @if (! empty($companySettings['logo_main_url']))
                            <img src="{{ $companySettings['logo_main_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-10 rounded-xl object-contain">
                        @else
                            <span>{{ $companySettings['trade_name'] ?? 'IITEC' }}</span>
                        @endif
                    </a>
                    @include('store.partials.navigation')
                </div>
            </header>

            <main>
                @if (session('status'))
                    <div class="container-shell pt-6">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="container-shell pt-6">
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <x-breadcrumbs :items="$breadcrumbs ?? ($seo['breadcrumbs'] ?? [])" />

                @yield('content')
            </main>

            <footer class="mt-16 border-t border-stone-200 bg-slate-950 text-slate-200">
                <div class="container-shell grid gap-10 py-14 md:grid-cols-3">
                    <div>
                        @if (! empty($companySettings['logo_light_url']))
                            <img src="{{ $companySettings['logo_light_url'] }}" alt="{{ $companySettings['trade_name'] }}" class="h-12 rounded-2xl object-contain">
                        @else
                            <p class="text-xl font-black uppercase tracking-[0.25em]">{{ $companySettings['trade_name'] }}</p>
                        @endif
                        <p class="mt-4 max-w-sm text-sm leading-7 text-slate-400">{{ $companySettings['short_message'] }}</p>
                    </div>
                    <div>
                        <h2 class="text-sm font-black uppercase tracking-[0.25em] text-white">Contacto</h2>
                        <div class="mt-4 space-y-2 text-sm text-slate-400">
                            <p>{{ $companySettings['phone'] }}</p>
                            <p>{{ $companySettings['main_email'] }}</p>
                            <p>{{ $companySettings['full_address'] }}</p>
                            <p>{{ $companySettings['business_hours'] }}</p>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-sm font-black uppercase tracking-[0.25em] text-white">Canales</h2>
                        <div class="mt-4 space-y-2 text-sm text-slate-400">
                            <p>Ventas: {{ $companySettings['sales_email'] }}</p>
                            <p>Soporte: {{ $companySettings['support_email'] }}</p>
                            @foreach ($companySettings['social_links'] as $socialLink)
                                <p class="truncate">{{ $socialLink }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
