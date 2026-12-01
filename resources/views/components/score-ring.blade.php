<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'score' => null,
    'size' => 72,
    'animate' => true,
    'label' => 'Score',
]));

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

foreach (array_filter(([
    'score' => null,
    'size' => 72,
    'animate' => true,
    'label' => 'Score',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $numericScore = is_numeric($score) ? min(100, max(0, (int) $score)) : null;
    $scoreColor = match (true) {
        $numericScore === null => 'var(--muted)',
        $numericScore >= 90 => 'var(--good)',
        $numericScore >= 75 => 'var(--accent-2)',
        $numericScore >= 50 => 'var(--ok)',
        default => 'var(--bad)',
    };
?>

<span
    <?php echo e($attributes->class(['relative inline-grid shrink-0 place-items-center rounded-full'])); ?>

    style="width: <?php echo e($size); ?>px; height: <?php echo e($size); ?>px; --score-color: <?php echo e($scoreColor); ?>;"
    role="img"
    aria-label="<?php echo e($numericScore === null ? $label . ': not checked' : $label . ' ' . $numericScore . ' out of 100'); ?>"
>
    <svg viewBox="0 0 40 40" class="absolute inset-0 size-full" fill="none" aria-hidden="true">
        <circle cx="20" cy="20" r="15.9155" stroke="var(--border-hi)" stroke-width="2.5"/>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($numericScore !== null): ?>
            <circle
                class="wp-score-ring__progress"
                cx="20"
                cy="20"
                r="15.9155"
                stroke="var(--score-color)"
                stroke-width="2.5"
                stroke-linecap="round"
                stroke-dasharray="<?php echo e($numericScore); ?>, 100"
                <?php if(! $animate): ?> style="transition: none" <?php endif; ?>
            />
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </svg>
    <span class="relative font-mono font-medium tracking-tight text-text" style="font-size: <?php echo e(max(12, (int) ($size * 0.22))); ?>px">
        <?php echo e($numericScore ?? '—'); ?>

    </span>
</span>
