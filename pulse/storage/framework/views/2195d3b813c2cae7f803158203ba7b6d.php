<?php $__env->startSection('title', 'Edit ' . $monitor->name . ' — Pulse'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-xl mx-auto px-4 sm:px-6 py-8 fade-in">
    <a href="<?php echo e(route('monitors.show', $monitor)); ?>" class="text-sm text-slate-400 hover:text-slate-200 inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Back
    </a>

    <h1 class="text-2xl font-bold tracking-tight text-white mt-3">Edit monitor</h1>
    <p class="text-sm text-slate-400 mt-1"><?php echo e($monitor->name); ?></p>

    <div class="relative mt-6 fade-in-late">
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

            <form method="POST" action="<?php echo e(route('monitors.update', $monitor)); ?>" class="space-y-4">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Name</label>
                    <div class="input-wrap flex items-center bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input type="text" id="name" name="name" value="<?php echo e(old('name', $monitor->name)); ?>" required
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                    </div>
                </div>

                <div>
                    <label for="url" class="block text-sm font-medium text-slate-300 mb-1.5">URL</label>
                    <div class="input-wrap flex items-center bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input type="url" id="url" name="url" value="<?php echo e(old('url', $monitor->url)); ?>" required
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5 font-mono text-sm">
                    </div>
                </div>

                <div>
                    <label for="interval_seconds" class="block text-sm font-medium text-slate-300 mb-1.5">Check interval</label>
                    <div class="input-wrap flex items-center gap-2 bg-slate-950/60 border border-slate-700 rounded-lg px-3.5">
                        <input type="number" id="interval_seconds" name="interval_seconds" value="<?php echo e(old('interval_seconds', $monitor->interval_seconds)); ?>"
                            min="10" step="10" required
                            class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-100 placeholder-slate-500 py-2.5">
                        <span class="text-sm text-slate-500">seconds</span>
                    </div>
                </div>

                <label class="flex items-center gap-2.5 cursor-pointer select-none pt-1">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" <?php echo e(old('is_active', $monitor->is_active) ? 'checked' : ''); ?>

                        class="w-4 h-4 rounded border-slate-600 bg-slate-900 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0 focus:ring-offset-slate-900">
                    <span class="text-sm text-slate-300">Active</span>
                    <span class="text-xs text-slate-500">— pause to stop checks without deleting</span>
                </label>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="btn-shimmer inline-flex items-center justify-center bg-indigo-500 hover:bg-indigo-400 text-white font-semibold rounded-lg px-5 py-2.5 transition-colors shadow-lg shadow-indigo-500/20">
                        Save changes
                    </button>
                    <a href="<?php echo e(route('monitors.show', $monitor)); ?>" class="text-sm text-slate-400 hover:text-slate-200">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/hadiali/MyProjects/UpTimeMonitor/pulse/resources/views/monitors/edit.blade.php ENDPATH**/ ?>