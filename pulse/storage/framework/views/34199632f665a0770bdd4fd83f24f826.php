
<div id="confirm-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div data-confirm-backdrop class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

    <div class="relative w-full max-w-md bg-slate-900/95 border border-slate-700/60 rounded-2xl shadow-2xl shadow-black/40 p-6">
        <div class="flex items-start gap-3">
            <span class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/30">
                <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </span>
            <div class="min-w-0">
                <h3 id="confirm-modal-title" class="text-base font-semibold text-white">Are you sure?</h3>
                <p id="confirm-modal-body" class="text-sm text-slate-400 mt-1">This action cannot be undone.</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-2">
            <button type="button" data-confirm-cancel
                class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-800/60 hover:bg-slate-800 border border-slate-700 text-slate-200 transition-colors">
                Cancel
            </button>
            <button type="button" data-confirm-ok
                class="px-4 py-2 rounded-lg text-sm font-semibold bg-rose-500 hover:bg-rose-400 text-white transition-colors">
                Confirm
            </button>
        </div>
    </div>
</div>

<?php if (! $__env->hasRenderedOnce('20a88098-ee5a-4485-831b-f574dc7875e1')): $__env->markAsRenderedOnce('20a88098-ee5a-4485-831b-f574dc7875e1'); ?>
<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const modal = document.getElementById('confirm-modal');
    if (!modal) return;

    const titleEl = modal.querySelector('#confirm-modal-title');
    const bodyEl  = modal.querySelector('#confirm-modal-body');
    const okBtn   = modal.querySelector('[data-confirm-ok]');
    const cancelBtn = modal.querySelector('[data-confirm-cancel]');
    const backdrop = modal.querySelector('[data-confirm-backdrop]');

    let pendingForm = null;

    function open(form, title, body, okLabel, isDanger) {
        pendingForm = form;
        titleEl.textContent = title || 'Are you sure?';
        bodyEl.textContent  = body  || 'This action cannot be undone.';
        okBtn.textContent   = okLabel || 'Confirm';
        okBtn.classList.toggle('bg-rose-500',  isDanger !== 'false');
        okBtn.classList.toggle('hover:bg-rose-400', isDanger !== 'false');
        okBtn.classList.toggle('bg-indigo-500', isDanger === 'false');
        okBtn.classList.toggle('hover:bg-indigo-400', isDanger === 'false');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function close() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pendingForm = null;
    }

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-confirm-trigger]');
        if (!trigger) return;
        e.preventDefault();
        const form = trigger.dataset.form
            ? document.getElementById(trigger.dataset.form)
            : trigger.closest('form');
        if (!form) return;
        open(
            form,
            trigger.dataset.confirmTitle || 'Are you sure?',
            trigger.dataset.confirmBody  || trigger.dataset.confirm || 'This action cannot be undone.',
            trigger.dataset.confirmOk    || 'Confirm',
            trigger.dataset.confirmDanger !== undefined ? trigger.dataset.confirmDanger : 'true'
        );
    });

    okBtn.addEventListener('click', () => {
        const f = pendingForm;
        close();
        if (f) f.submit();
    });
    cancelBtn.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
    });
})();
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH /home/hadiali/MyProjects/UpTimeMonitor/pulse/resources/views/partials/confirm-modal.blade.php ENDPATH**/ ?>