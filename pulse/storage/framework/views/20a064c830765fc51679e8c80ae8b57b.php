<div>
<?php
    $status = $monitor->last_status;
    $next = $monitor->last_checked_at
        ? \Carbon\Carbon::parse($monitor->last_checked_at)->addSeconds($monitor->interval_seconds)
        : null;
    $lastCheck = $monitor->checks()->latest('id')->first();
    $recentChecks = $monitor->checks()->latest('id')->limit(50)->get();
    $openIncident = $monitor->incidents()->whereNull('resolved_at')->latest('started_at')->first();
    $hasHistory = $monitor->checks()->exists() || $monitor->incidents()->exists();

    $statusCodeColor = function ($code) {
        if ($code === null) return 'text-slate-500';
        if ($code >= 200 && $code < 300) return 'text-emerald-400';
        if ($code >= 300 && $code < 400) return 'text-amber-400';
        return 'text-rose-400';
    };

    $spark = $monitor->checks()
        ->whereNotNull('response_time_ms')
        ->orderBy('id')
        ->limit(60)
        ->get(['response_time_ms', 'status'])
        ->pluck('response_time_ms')
        ->map(fn ($v) => (int) $v)
        ->all();
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 fade-in" wire:poll.5s="refresh">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="mb-4 p-3.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-sm text-emerald-300 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <a href="<?php echo e(route('monitors.index')); ?>" class="text-sm text-slate-400 hover:text-slate-200 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        All monitors
    </a>

    <div class="mt-3 flex items-start justify-between gap-4">
        <div class="min-w-0">
            <div class="flex items-center gap-2.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status === 'up'): ?>
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/50"></span>
                <?php elseif($status === 'down'): ?>
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-rose-400 shadow-lg shadow-rose-400/50 animate-pulse"></span>
                <?php else: ?>
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <h1 class="text-2xl font-bold tracking-tight text-white truncate"><?php echo e($monitor->name); ?></h1>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$monitor->is_active): ?>
                    <span class="text-[10px] uppercase tracking-wider px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">Paused</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <a href="<?php echo e($monitor->url); ?>" target="_blank" rel="noopener" class="text-sm text-slate-400 hover:text-slate-200 font-mono mt-1 inline-block break-all">
                <?php echo e($monitor->url); ?> ↗
            </a>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="<?php echo e(route('monitors.edit', $monitor)); ?>"
               class="inline-flex items-center gap-1.5 bg-slate-800/60 hover:bg-slate-800 border border-slate-700 text-slate-200 font-medium rounded-lg px-3 py-2 transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form id="delete-monitor-<?php echo e($monitor->id); ?>" method="POST" action="<?php echo e(route('monitors.destroy', $monitor)); ?>" class="inline">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            </form>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasHistory): ?>
                <form id="clear-history-<?php echo e($monitor->id); ?>" method="POST" action="<?php echo e(route('monitors.history.clear', $monitor)); ?>" class="inline">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                </form>
                <button type="button"
                    data-confirm-trigger
                    data-form="clear-history-<?php echo e($monitor->id); ?>"
                    data-confirm-title="Clear history?"
                    data-confirm-body="This will remove all checks and incidents for &quot;<?php echo e($monitor->name); ?>&quot;. The monitor itself will be kept."
                    data-confirm-ok="Clear history"
                    data-confirm-danger="true"
                    class="inline-flex items-center gap-1.5 bg-slate-800/60 hover:bg-amber-500/10 hover:text-amber-400 border border-slate-700 hover:border-amber-500/30 text-slate-200 font-medium rounded-lg px-3 py-2 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                    </svg>
                    Clear history
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <button type="button"
                data-confirm-trigger
                data-form="delete-monitor-<?php echo e($monitor->id); ?>"
                data-confirm-title="Delete monitor?"
                data-confirm-body="&quot;<?php echo e($monitor->name); ?>&quot; and all its checks will be removed."
                data-confirm-ok="Delete"
                class="inline-flex items-center gap-1.5 bg-slate-800/60 hover:bg-rose-500/10 hover:text-rose-400 border border-slate-700 hover:border-rose-500/30 text-slate-200 font-medium rounded-lg px-3 py-2 transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                </svg>
                Delete
            </button>
        </div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
        <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 hover:border-slate-700 transition-colors">
            <div class="text-xs uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1 text-lg font-semibold text-slate-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status === 'up'): ?> Up
                <?php elseif($status === 'down'): ?> Down
                <?php else: ?> Pending
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 hover:border-slate-700 transition-colors">
            <div class="text-xs uppercase tracking-wider text-slate-500">Last response</div>
            <div class="mt-1 text-lg font-semibold text-slate-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastCheck && $lastCheck->response_time_ms !== null): ?>
                    <?php echo e($lastCheck->response_time_ms); ?><span class="text-sm text-slate-500 font-normal">ms</span>
                <?php else: ?>
                    <span class="text-slate-500 text-base font-normal">—</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 hover:border-slate-700 transition-colors">
            <div class="text-xs uppercase tracking-wider text-slate-500">Last code</div>
            <div class="mt-1 text-lg font-semibold <?php echo e($statusCodeColor($lastCheck?->status_code)); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastCheck && $lastCheck->status_code !== null): ?>
                    <?php echo e($lastCheck->status_code); ?>

                <?php else: ?>
                    <span class="text-slate-500 text-base font-normal">—</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 hover:border-slate-700 transition-colors">
            <div class="text-xs uppercase tracking-wider text-slate-500">Next check</div>
            <div class="mt-1 text-lg font-semibold text-slate-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($next && $next->isFuture() && $monitor->is_active): ?>
                    in <?php echo e((int) max(0, \Carbon\Carbon::now()->diffInSeconds($next))); ?>s
                <?php elseif(!$monitor->is_active): ?>
                    <span class="text-slate-500 text-base font-normal">paused</span>
                <?php else: ?>
                    <span class="text-slate-500 text-base font-normal">—</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="mt-5 bg-slate-900/60 border border-slate-800 rounded-xl p-5 hover:border-slate-700 transition-colors">
        <div class="flex items-center justify-between mb-3">
            <div class="text-sm font-semibold text-slate-300">Response time</div>
            <div class="text-xs text-slate-500">
                <?php echo e(count($spark)); ?> samples
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($spark)): ?>
                    · current <?php echo e($lastCheck?->response_time_ms); ?>ms
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($spark) < 2): ?>
            <div class="h-24 flex items-center justify-center text-sm text-slate-500">
                Not enough data yet.
            </div>
        <?php else: ?>
            <?php
                $w = 600; $h = 96; $pad = 4;
                $max = max($spark) ?: 1;
                $min = min($spark);
                $range = max(1, $max - $min);
                $step = ($w - 2 * $pad) / max(1, count($spark) - 1);
                $points = [];
                foreach ($spark as $i => $v) {
                    $x = $pad + $i * $step;
                    $y = $pad + ($h - 2 * $pad) * (1 - ($v - $min) / $range);
                    $points[] = round($x, 1) . ',' . round($y, 1);
                }
                $pointsStr = implode(' ', $points);
                $lastX = $pad + (count($spark) - 1) * $step;
                $lastY = $pad + ($h - 2 * $pad) * (1 - (end($spark) - $min) / $range);
                $areaPath = $pointsStr . " {$lastX}," . ($h - $pad) . " {$pad}," . ($h - $pad);
            ?>
            <svg viewBox="0 0 <?php echo e($w); ?> <?php echo e($h); ?>" class="w-full h-24" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="sparkFill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%"   stop-color="#6366f1" stop-opacity="0.35"/>
                        <stop offset="100%" stop-color="#6366f1" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <polygon points="<?php echo e($areaPath); ?>" fill="url(#sparkFill)"/>
                <polyline points="<?php echo e($pointsStr); ?>" fill="none" stroke="#818cf8" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
                <circle cx="<?php echo e(round($lastX, 1)); ?>" cy="<?php echo e(round($lastY, 1)); ?>" r="3" fill="#6366f1"/>
            </svg>
            <div class="mt-2 flex justify-between text-[11px] text-slate-500 font-mono">
                <span>min <?php echo e($min); ?>ms</span>
                <span>max <?php echo e($max); ?>ms</span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openIncident): ?>
        <div class="mt-5 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 flex items-start gap-3">
            <span class="mt-0.5 inline-block w-2 h-2 rounded-full bg-rose-400 animate-pulse"></span>
            <div>
                <div class="text-sm text-rose-300 font-medium">Incident open since <?php echo e($openIncident->started_at->diffForHumans()); ?></div>
                <div class="text-xs text-rose-400/80 mt-0.5">Started <?php echo e($openIncident->started_at->toDayDateTimeString()); ?></div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="mt-8">
        <h2 class="text-sm font-semibold text-slate-300 uppercase tracking-wider mb-3">Recent checks</h2>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentChecks->isEmpty()): ?>
            <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-6 text-center text-sm text-slate-400">
                No checks yet. The dispatcher runs every minute.
            </div>
        <?php else: ?>
            <div class="bg-slate-900/60 border border-slate-800 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-slate-500 border-b border-slate-800">
                            <th class="px-4 py-2.5 font-medium">When</th>
                            <th class="px-4 py-2.5 font-medium">Status</th>
                            <th class="px-4 py-2.5 font-medium">Code</th>
                            <th class="px-4 py-2.5 font-medium">Response</th>
                            <th class="px-4 py-2.5 font-medium">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentChecks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="border-b border-slate-800/60 last:border-0 hover:bg-slate-800/30 transition-colors">
                                <td class="px-4 py-2.5 text-slate-300 font-mono text-xs"><?php echo e($check->checked_at->format('Y-m-d H:i:s')); ?></td>
                                <td class="px-4 py-2.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($check->status === 'up'): ?>
                                        <span class="text-emerald-400">up</span>
                                    <?php else: ?>
                                        <span class="text-rose-400">down</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-4 py-2.5 text-slate-300 font-mono text-xs <?php echo e($statusCodeColor($check->status_code)); ?>"><?php echo e($check->status_code ?? '—'); ?></td>
                                <td class="px-4 py-2.5 text-slate-300 font-mono text-xs">
                                    <?php echo e($check->response_time_ms !== null ? $check->response_time_ms . 'ms' : '—'); ?>

                                </td>
                                <td class="px-4 py-2.5 text-slate-500 text-xs truncate max-w-xs"><?php echo e($check->error_message ?? ''); ?></td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</div><?php /**PATH /home/hadiali/MyProjects/UpTimeMonitor/pulse/resources/views/livewire/monitor-show.blade.php ENDPATH**/ ?>