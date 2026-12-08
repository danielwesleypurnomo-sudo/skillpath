{{-- V3.0.0 M0.5b — Landing: porting 1:1 dari V2.6.6 index.php (CSS asli, font asli) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="google-site-verification" content="AYJdKRGaI03wT4iU7HnN89WxeT7FQLbv-ETb88EXjyY" />

        <title>SkillPath | Jelajahi Profesi dan Uji Kemampuan Dasar</title>
        <meta name="description" content="SkillPath — pilih profesi, uji kompetensi dasar, dan pelajari materi yang ditulis Tim SkillPath UMN. Jelajahi • Uji • Pelajari • Tingkatkan.">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:title" content="SkillPath | Jelajahi Profesi dan Uji Kemampuan Dasar">
        <meta property="og:description" content="Pilih profesi, kerjakan Asesmen Awal, pelajari materi sesuai hasilmu bersama Pathy AI.">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="SkillPath">
        <meta property="og:locale" content="id_ID">
        <meta property="og:image" content="{{ asset('assets/images/og-skillpath.png') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="SkillPath | Jelajahi Profesi dan Uji Kemampuan Dasar">
        <meta name="twitter:description" content="Pilih profesi, kerjakan Asesmen Awal, pelajari materi sesuai hasilmu bersama Pathy AI.">
        <meta name="twitter:image" content="{{ asset('assets/images/og-skillpath.png') }}">
        <link rel="icon" href="/images/favicon-32.png" type="image/png">
        <script type="application/ld+json">
        {!! json_encode([
            '@' . 'context' => 'https://schema.org',
            '@' . 'type' => 'WebApplication',
            'name' => 'SkillPath',
            'url' => url('/'),
            'applicationCategory' => 'EducationalApplication',
            'operatingSystem' => 'Web',
            'inLanguage' => 'id',
            'description' => 'Platform eksplorasi 5 profesi digital, asesmen kompetensi dasar, gap analysis, materi belajar mandiri, dan asisten belajar Pathy AI buatan Tim SkillPath UMN.',
            'offers' => [
                '@' . 'type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'IDR',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>

        {{-- Font asli V2.6.6: Inter + Poppins --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap">
        <link rel="preload" as="font" type="font/woff2" href="https://fonts.gstatic.com/s/poppins/v21/pxiByp8kv8JHgFVrLEj6Z1xlFd2JQEk.woff2" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

        {{-- Bootstrap + ikon + CSS asli V2.6.6 (styles.css utuh; V3.0.1: landing memakai styles.css agar skip-link & fitur CSS baru ikut termuat) --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <script src="/assets/js/theme-init.js"></script>
        <link rel="stylesheet" href="/assets/css/styles.css">
        <link rel="stylesheet" href="/assets/css/intro-loader.css">
        <script>
        (function(){try{
            if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
            var p=new URLSearchParams(location.search);
            if(p.get('intro')==='1'||(p.get('intro')!=='0'&&!sessionStorage.getItem('skillpath_intro_velocity_85s_seen_v1'))){document.documentElement.classList.add('sp-intro-pending')}
        }catch(e){document.documentElement.classList.add('sp-intro-pending')}})();
        </script>
    </head>
    <body>
        @include('layouts.partials.intro-loader')
        @yield('content')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
