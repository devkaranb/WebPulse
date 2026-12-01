<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['score' => null, 'grade' => null]));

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

foreach (array_filter((['score' => null, 'grade' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $numericScore = is_numeric($score) ? (int) $score : null;
    $computedGrade = $grade ?? match (true) {
        $numericScore === null => 'Not checked',
        $numericScore >= 90 => 'Excellent',
        $numericScore >= 75 => 'Good',
        $numericScore >= 50 => 'Needs work',
        default => 'Poor',
    };
    $gradeClass = match ($computedGrade) {
        'Excellent' => 'border-good/20 bg-good/10 text-good',
        'Good' => 'border-accent-2/20 bg-accent-2/10 text-accent-2',
        'Needs work' => 'border-ok/20 bg-ok/10 text-ok',
        'Poor' => 'border-bad/20 bg-bad/10 text-bad',
        default => 'border-border bg-surface-2 text-muted',
    };
?>

<span <?php echo e($attributes->class(['inline-flex min-h-7 items-center rounded-full border px-2.5 py-1 text-xs font-medium', $gradeClass])); ?>>
    <?php echo e($computedGrade); ?>

</span>
