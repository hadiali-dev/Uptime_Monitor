<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account — Pulse</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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
        .input-wrap input { transition: box-shadow .2s ease, border-color .2s ease, background-color .2s ease; }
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
</head>
<body class="bg-aurora text-slate-200 min-h-screen flex items-center justify-center p-4 selection:bg-indigo-500/30 overflow-x-hidden">

    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="orb"></div>
        <div class="absolute inset-0 bg-grid opacity-60"></div>
    </div>

    <div class="w-full max-w-md">

        <div class="text-center mb-7 fade-in">
            <div class="relative inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 shadow-lg shadow-indigo-500/20 mb-5">
                <span class="pulse-ring"></span>
                <span class="pulse-ring delay-1"></span>
                <svg class="w-6 h-6 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Create account</h1>
            <p class="text-sm text-slate-400 mt-1.5">Start monitoring your endpoints.</p>
        </div>

        <div class="relative fade-in-late">
            <div class="absolute -inset-px rounded-2xl bg-gradient-to-b from-white/10 to-transparent pointer-events-none"></div>
            <div class="relative bg-slate-900/60 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/40 p-6 sm:p-8 backdrop-blur-2xl">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30">
                        <ul class="text-sm text-rose-300 space-y-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><?php echo e($error); ?></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Name</label>
                        <div class="input-wrap flex items-center gap-2 bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>"
                                required autofocus autocomplete="name" placeholder="Your name"
                                class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                        <div class="input-wrap flex items-center gap-2 bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                                required autocomplete="email" placeholder="you@example.com"
                                title="Use the format you@example.com"
                                class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                        <div class="input-wrap flex items-center gap-2 bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                                class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                            <button type="button" id="toggle-pw" class="text-slate-500 hover:text-slate-300 transition-colors p-1" aria-label="Show password">
                                <svg id="eye-off" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                                <svg id="eye-on" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1.5">Confirm password</label>
                        <div class="input-wrap flex items-center gap-2 bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                                class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                        </div>
                    </div>

                    <button type="submit"
                        class="btn-shimmer w-full mt-2 inline-flex items-center justify-center bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-4 py-3 transition-colors duration-200 shadow-lg shadow-indigo-500/20 active:scale-[0.99]">
                        Create account
                    </button>
                </form>
            </div>
        </div>

        <p class="mt-6 text-center text-sm text-slate-400 fade-in-late">
            Already have an account?
            <a href="<?php echo e(route('login')); ?>" class="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Sign in</a>
        </p>
    </div>

    <script>
        const pw = document.getElementById('password');
        const tg = document.getElementById('toggle-pw');
        const eyeOn  = document.getElementById('eye-on');
        const eyeOff = document.getElementById('eye-off');
        tg.addEventListener('click', () => {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            eyeOn.classList.toggle('hidden', !show);
            eyeOff.classList.toggle('hidden', show);
        });
    </script>
</body>
</html>
<?php /**PATH /home/hadiali/MyProjects/UpTimeMonitor/pulse/resources/views/auth/register.blade.php ENDPATH**/ ?>