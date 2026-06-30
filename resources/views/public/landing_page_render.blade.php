<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO Metadata -->
    <title>{{ $landingPage->seo_title ?? $landingPage->title }}</title>
    <meta name="description" content="{{ $landingPage->seo_description }}">
    
    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $landingPage->seo_title ?? $landingPage->title }}">
    <meta property="og:description" content="{{ $landingPage->seo_description }}">
    @if($landingPage->thumbnail)
        <meta property="og:image" content="{{ $landingPage->thumbnail }}">
    @endif

    <!-- Custom Head Tracking & Code -->
    @include('layouts.partials.tracking-scripts')
    {!! $landingPage->tracking_codes !!}
    {!! $landingPage->head_code !!}

    <!-- Custom CSS -->
    @if($landingPage->custom_css)
        <style>
            {!! $landingPage->custom_css !!}
        </style>
    @endif
</head>
<body>
    @include('layouts.partials.tracking-noscript')

    <!-- Main HTML Body Content -->
    {!! $landingPage->html_content !!}

    <!-- Custom JS -->
    @if($landingPage->custom_js)
        <script>
            {!! $landingPage->custom_js !!}
        </script>
    @endif

    <!-- Automatic CTA Checkout Link Rewriter & UTM Forwarder -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Find all anchor links that point to #checkout, #register, /checkout or have checkout classes
            const ctaSelectors = 'a[href="#checkout"], a[href="#register"], a[href="/checkout"], .btn-checkout, .cta-checkout';
            const ctaLinks = document.querySelectorAll(ctaSelectors);
            
            const checkoutUrl = "{{ route('checkout.show', ['landing_slug' => $landingPage->slug]) }}";
            const urlParams = new URLSearchParams(window.location.search);

            ctaLinks.forEach(function(link) {
                // Clone URL parameters for this link
                const params = new URLSearchParams(urlParams.toString());
                
                // Read package index from attribute
                const packageIndex = link.getAttribute('data-package-index');
                if (packageIndex !== null && packageIndex !== '') {
                    params.set('package_index', packageIndex);
                }
                
                const queryString = params.toString();
                link.href = checkoutUrl + (queryString ? '?' + queryString : '');
            });
        });
    </script>

    <!-- Before Body End Code -->
    {!! $landingPage->body_end_code !!}

</body>
</html>
