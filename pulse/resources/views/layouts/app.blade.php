<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pulse')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body { font-family: 'Inter', sans-serif; }

        .bg-aurora {
            background:
                radial-gradient(ellipse 70% 55% at 50% 0%, rgba(99,102,241,0.22), transparent 60%),
                #05060f;
        }

        @keyframes drift {
            0%, 100% { transform: translate(0,0) scale(1); }
            50%      { transform: translate(20px, -20px) scale(1.05); }
        }
        .orb { position: absolute; width: 420px; height: 420px; border-radius: 9999px;
               background: #6366f1; filter: blur(90px); opacity: .35;
               top: -120px; left: 50%; transform: translateX(-50%);
               animation: drift 10s ease-in-out infinite; pointer-events: none; }

        .bg-grid {
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, #000 30%, transparent 80%);
        }

        @keyframes ring {
            0%   { transform: scale(0.9); opacity: 0.6; }
            80%  { transform: scale(1.6); opacity: 0;   }
            100% { transform: scale(1.6); opacity: 0;   }
        }
        .pulse-ring { position: absolute; inset: 0; border-radius: 1rem; border: 2px solid #6366f1; animation: ring 2.2s cubic-bezier(.4,0,.2,1) infinite; }
        .pulse-ring.delay-1 { animation-delay: 0.7s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in      { animation: fadeInUp .4s ease-out both; }
        .fade-in-late { animation: fadeInUp .4s ease-out .08s both; }

        .input-wrap { position: relative; }
        .input-wrap input,
        .input-wrap select,
        .input-wrap textarea { transition: box-shadow .2s ease, border-color .2s ease, background-color .2s ease; }
        .input-wrap:focus-within {
            box-shadow: 0 0 0 4px rgba(99,102,241,0.18);
            border-color: #6366f1;
        }

        .btn-shimmer { position: relative; overflow: hidden; }
        .btn-shimmer::after {
            content: ""; position: absolute; top: 0; left: -120%; height: 100%; width: 60%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: skewX(-20deg);
            transition: left .6s ease;
        }
        .btn-shimmer:hover::after { left: 130%; }
    </style>

    @stack('head')
</head>
<body class="bg-aurora text-slate-200 min-h-screen selection:bg-indigo-500/30 overflow-x-hidden">

    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="orb"></div>
        <div class="absolute inset-0 bg-grid opacity-60"></div>
    </div>

    @auth
        @include('partials.nav')
    @endauth

    <main @auth class="pt-16" @endauth>
        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    @include('partials.confirm-modal')

    @stack('scripts')
</body>
</html>
