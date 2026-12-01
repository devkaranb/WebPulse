<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status' => 'info', 'label' => null]));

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

foreach (array_filter((['status' => 'info', 'label' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $normalizedStatus = strtolower(str_replace('-', '_', $status));
    $statusLabel = $label ?? match ($normalizedStatus) {
        'pass', 'done', 'completed' => 'Pass',
        'warn', 'warning' => 'Warning',
        'fail', 'failed' => 'Failed',
        'not_checked', 'skipped' => 'Not checked',
        'running' => 'Running',
        'queued', 'pending' => 'Queued',
        default => ucfirst($normalizedStatus),
    };
    $statusClass = match ($normalizedStatus) {
        'pass', 'done', 'completed' => 'border-good/20 bg-good/10 text-good',
        'warn', 'warning' => 'border-ok/20 bg-ok/10 text-ok',
        'fail', 'failed' => 'border-bad/20 bg-bad/10 text-bad',
        'not_checked', 'skipped' => 'border-border bg-surface-2 text-muted',
        'running', 'queued', 'pending' => 'border-accent/25 bg-accent/10 text-accent-2',
        default => 'border-info/20 bg-info/10 text-info',
    };
?>

<span <?php echo e($attributes->class(['inline-flex min-h-7 items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-medium', $statusClass])); ?>>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($normalizedStatus, ['running', 'queued', 'pending'], true)): ?>
        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php echo e($statusLabel); ?>

</span>
