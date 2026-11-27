{{-- <head> compartilhado + bootstrap de window.PR para todos os layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Suprir — Compras & Suprimentos</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Dados canônicos compartilhados com os stores do Alpine
    // (espelha procurement/react src/data/mock.ts + src/stores).
    window.PR = {
        categories: @json(\App\Support\PrData::categories()),
        costCenters: @json(\App\Support\PrData::costCenters()),
        members: @json(\App\Support\PrData::members()),
        items: @json(\App\Support\PrData::items()),
        suppliers: @json(\App\Support\PrData::suppliers()),
        requests: @json(\App\Support\PrData::requests()),
        quotes: @json(\App\Support\PrData::quotes()),
        orders: @json(\App\Support\PrData::orders()),
        company: @json(\App\Support\PrData::COMPANY),
        currentMemberId: {{ \App\Support\PrData::CURRENT_MEMBER_ID }},
        terms: @json(\App\Support\PrData::TERMS),
        integrityTopics: @json(\App\Support\PrData::INTEGRITY_TOPICS),
        howSteps: @json(\App\Support\PrData::HOW_STEPS),
        policyFaq: @json(\App\Support\PrData::POLICY_FAQ),
        signupDocs: @json(\App\Support\PrData::SIGNUP_DOCS),
        channel: @json(\App\Support\PrData::CHANNEL),
        user: @json(session('user')),
        demo: { email: @json(\App\Support\MockUsers::DEMO_EMAIL), password: @json(\App\Support\MockUsers::DEMO_PASSWORD) },
    };
</script>
@stack('head')
