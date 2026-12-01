<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['id', 'title', 'description' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['id', 'title', 'description' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($trigger)): ?>
        <span class="contents" @click="$refs.dialog.showModal()"><?php echo e($trigger); ?></span>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <dialog
        id="<?php echo e($id); ?>"
        x-ref="dialog"
        aria-labelledby="<?php echo e($id); ?>-title"
        <?php if($description): ?> aria-describedby="<?php echo e($id); ?>-description" <?php endif; ?>
        class="wp-modal fixed inset-0 m-auto max-h-[min(90svh,48rem)] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border border-border-hi bg-surface p-0 text-text shadow-2xl backdrop:bg-transparent"
        @click="if ($event.target === $el) $el.close()"
    >
        <div class="flex items-start justify-between gap-5 border-b border-border px-5 py-5 sm:px-6">
            <div>
                <h2 id="<?php echo e($id); ?>-title" class="font-heading text-lg font-semibold tracking-tight"><?php echo e($title); ?></h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($description): ?>
                    <p id="<?php echo e($id); ?>-description" class="mt-1 text-sm leading-6 text-muted"><?php echo e($description); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <button type="button" class="grid size-11 shrink-0 place-items-center rounded-xl text-muted transition hover:bg-surface-2 hover:text-text" aria-label="Close dialog" @click="$refs.dialog.close()">
                <svg viewBox="0 0 20 20" class="size-5" fill="none" aria-hidden="true">
                    <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <div class="p-5 sm:p-6">
            <?php echo e($slot); ?>

        </div>
    </dialog>
</div>
