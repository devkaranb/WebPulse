<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['message', 'type' => 'info', 'duration' => 4000]));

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

foreach (array_filter((['message', 'type' => 'info', 'duration' => 4000]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $toastClass = match ($type) {
        'success' => 'border-good/25 text-good',
        'warning' => 'border-ok/25 text-ok',
        'error' => 'border-bad/25 text-bad',
        default => 'border-info/25 text-info',
    };
?>

<div
    x-data="{ visible: true }"
    x-init="setTimeout(() => visible = false, <?php echo e((int) $duration); ?>)"
    x-show="visible"
    x-transition:enter="transition duration-200 ease-out"
    x-transition:enter-start="translate-y-2 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition duration-150 ease-in"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="status"
    aria-live="polite"
    class="fixed inset-x-4 bottom-[calc(5.5rem+env(safe-area-inset-bottom))] z-50 mx-auto flex max-w-md items-center justify-between gap-4 rounded-xl border bg-surface px-4 py-3 text-sm shadow-2xl lg:inset-x-auto lg:bottom-auto lg:right-6 lg:top-6 <?php echo e($toastClass); ?>"
>
    <span class="text-text"><?php echo e($message); ?></span>
    <button type="button" class="grid size-11 shrink-0 place-items-center rounded-lg text-muted hover:bg-surface-2 hover:text-text" aria-label="Dismiss notification" @click="visible = false">
        <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true">
            <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
    </button>
</div>
