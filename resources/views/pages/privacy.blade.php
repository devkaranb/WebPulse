<?php if (isset($component)) { $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.public','data' => ['title' => 'Privacy','description' => 'Privacy information for WebPulse. This draft must be reviewed and replaced before launch.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Privacy','description' => 'Privacy information for WebPulse. This draft must be reviewed and replaced before launch.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <main class="mx-auto min-h-svh max-w-3xl px-4 py-10 sm:px-6 sm:py-16">
        <a href="<?php echo e(route('home')); ?>" class="inline-flex min-h-11 items-center gap-2 text-sm text-muted transition hover:text-text">
            <span aria-hidden="true">←</span> Back to WebPulse
        </a>
        <article class="wp-card mt-6 p-5 sm:p-8">
            <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-ok">Draft — review before launch</p>
            <h1 class="mt-3 font-heading text-3xl font-semibold tracking-[-0.04em] text-text">Privacy</h1>
            <p class="mt-4 text-sm leading-6 text-muted">
                This page is placeholder content, not a complete privacy policy. The site operator must review it and replace it with accurate information about data collection, use, retention, service providers, user rights, and contact details before making WebPulse available to users.
            </p>
            <div class="mt-6 rounded-xl border border-ok/20 bg-ok/5 p-4 text-sm leading-6 text-text">
                Do not rely on this draft as legal advice or as a description of finalized data practices.
            </div>
        </article>
    </main>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd)): ?>
<?php $attributes = $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd; ?>
<?php unset($__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd)): ?>
<?php $component = $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd; ?>
<?php unset($__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd); ?>
<?php endif; ?>
