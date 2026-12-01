<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['values' => [], 'label' => 'Score history']));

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

foreach (array_filter((['values' => [], 'label' => 'Score history']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $numericValues = array_values(array_filter($values, fn ($value) => is_numeric($value)));
    $valueCount = count($numericValues);
    $minimum = count($numericValues) ? min($numericValues) : 0;
    $range = count($numericValues) ? max($numericValues) - $minimum : 0;
    $lastIndex = max(1, $valueCount - 1);
    $points = collect($numericValues)->map(function ($value, $index) use ($minimum, $range, $lastIndex, $valueCount) {
        $x = $valueCount === 1 ? 50 : ($index / $lastIndex) * 100;
        $y = 28 - (($range === 0 ? 0.5 : ($value - $minimum) / $range) * 22);

        return number_format($x, 2, '.', '') . ',' . number_format($y, 2, '.', '');
    })->implode(' ');
?>

<svg
    <?php echo e($attributes->class(['h-8 w-full overflow-visible'])); ?>

    viewBox="0 0 100 32"
    preserveAspectRatio="none"
    role="img"
    aria-label="<?php echo e($label); ?><?php echo e($valueCount ? ': ' . implode(', ', $numericValues) : ': no scores yet'); ?>"
>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($points !== ''): ?>
        <polyline points="<?php echo e($points); ?>" fill="none" stroke="var(--accent-2)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
    <?php else: ?>
        <path d="M2 16h96" stroke="var(--border-hi)" stroke-width="1.5" stroke-dasharray="3 4" vector-effect="non-scaling-stroke"/>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</svg>
