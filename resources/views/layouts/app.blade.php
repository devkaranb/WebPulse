<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07080b">
    <title><?php echo e($title ?? config('app.name', 'WebPulse')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="font-sans text-text antialiased">
    <?php
        $user = auth()->user();
        $userName = $user?->name ?: 'Your workspace';
        $avatarInitial = mb_strtoupper(mb_substr($userName, 0, 1));
        $userPlan = $user ? config('webpulse.plans.'.$user->plan) : null;
        $scansTodayLimit = $userPlan['max_scans_per_day'] ?? null;
        $scansTodayUsed = $user ? $user->scans()->where('created_at', '>=', now()->startOfDay())->count() : 0;
        $planName = $userPlan['name'] ?? 'Free';
        $navigation = [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'match' => 'dashboard', 'icon' => 'dashboard'],
            ['label' => 'Websites', 'href' => '/websites', 'match' => 'websites*', 'icon' => 'websites'],
            ['label' => 'Settings', 'href' => '/settings', 'match' => 'settings', 'icon' => 'settings'],
        ];
    ?>

    <div class="min-h-svh bg-bg">
        <header class="fixed inset-x-0 top-0 z-30 border-b border-border bg-bg/85 px-4 backdrop-blur-xl lg:hidden">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between">
                <a href="/" class="inline-flex min-h-11 items-center gap-2.5 rounded-lg text-text" aria-label="WebPulse home">
                    <span class="grid size-8 place-items-center rounded-xl bg-accent/15 text-accent-2 ring-1 ring-inset ring-accent/25">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true">
                            <path d="M3.5 12h4l2.2-6 4.1 12 2.2-6h4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="font-heading text-base font-semibold tracking-tight">WebPulse</span>
                </a>
                <div class="flex items-center gap-2">
                    <span class="grid size-9 place-items-center overflow-hidden rounded-full border border-border-hi bg-surface-2 text-sm font-medium text-text" aria-label="<?php echo e($userName); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->avatar_url): ?>
                            <img src="<?php echo e($user->avatar_url); ?>" alt="" class="size-full object-cover" referrerpolicy="no-referrer">
                        <?php else: ?>
                            <?php echo e($avatarInitial); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg px-3 text-xs font-medium text-muted transition hover:bg-surface-2 hover:text-text">
                                Sign out
                            </button>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </header>

        <aside class="fixed inset-y-0 left-0 z-20 hidden w-64 flex-col border-r border-border bg-bg px-4 py-5 lg:flex">
            <a href="/" class="mb-9 inline-flex min-h-11 items-center gap-3 rounded-lg px-2 text-text" aria-label="WebPulse home">
                <span class="grid size-9 place-items-center rounded-xl bg-accent/15 text-accent-2 ring-1 ring-inset ring-accent/25">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true">
                        <path d="M3.5 12h4l2.2-6 4.1 12 2.2-6h4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="font-heading text-lg font-semibold tracking-tight">WebPulse</span>
            </a>

            <p class="px-3 pb-2 font-mono text-[10px] font-medium uppercase tracking-[0.16em] text-muted">Workspace</p>
            <nav aria-label="Main navigation" class="space-y-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navigation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php ($active = request()->is($item['match']) || ($item['label'] === 'Websites' && request()->is('sites/*'))); ?>
                    <a
                        href="<?php echo e($item['href']); ?>"
                        <?php if($active): ?> aria-current="page" <?php endif; ?>
                        class="<?php echo e($active ? 'bg-surface-2 text-text ring-1 ring-inset ring-border' : 'text-muted hover:bg-surface hover:text-text'); ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium transition-colors duration-200"
                    >
                        <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['name' => $item['icon'],'class' => 'size-[18px] shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'class' => 'size-[18px] shrink-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $attributes = $__attributesOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__attributesOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $component = $__componentOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__componentOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
                        <span><?php echo e($item['label']); ?></span>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </nav>

            <div class="mt-auto space-y-3">
                <section class="wp-card p-4" aria-label="Scan usage">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs font-medium text-text">Scan usage</p>
                        <span class="rounded-full border border-border px-2 py-1 font-mono text-[10px] text-muted"><?php echo e($planName); ?> plan</span>
                    </div>
                    <p class="mt-2 text-xs leading-5 text-muted">
                        <?php echo e($scansTodayUsed); ?><?php echo e($scansTodayLimit ? ' / '.$scansTodayLimit : ''); ?> scans used today.
                    </p>
                </section>

                <div class="flex min-h-14 items-center gap-3 rounded-xl border border-border px-3 py-2">
                    <span class="grid size-9 shrink-0 place-items-center overflow-hidden rounded-full border border-border-hi bg-surface-2 text-sm font-medium text-text">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user?->avatar_url): ?>
                            <img src="<?php echo e($user->avatar_url); ?>" alt="" class="size-full object-cover" referrerpolicy="no-referrer">
                        <?php else: ?>
                            <?php echo e($avatarInitial); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-text"><?php echo e($userName); ?></p>
                        <p class="truncate text-xs text-muted"><?php echo e($user?->email ?? 'Local workspace'); ?></p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="ml-auto">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg px-3 text-xs font-medium text-muted transition hover:bg-surface-2 hover:text-text">
                                Sign out
                            </button>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </aside>

        <main class="min-h-svh px-4 pb-[calc(6rem+env(safe-area-inset-bottom))] pt-20 sm:px-6 lg:ml-64 lg:px-10 lg:pb-10 lg:pt-10">
            <div class="mx-auto w-full max-w-[1200px]">
                <?php echo $__env->yieldContent('content'); ?>
                <?php echo e($slot ?? ''); ?>

            </div>
        </main>

        <nav aria-label="Main navigation" class="fixed inset-x-0 bottom-0 z-30 border-t border-border bg-bg/90 px-2 pb-[env(safe-area-inset-bottom)] backdrop-blur-xl lg:hidden">
            <div class="mx-auto grid h-[calc(4.25rem+env(safe-area-inset-bottom))] max-w-lg grid-cols-3 items-center gap-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navigation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php ($active = request()->is($item['match']) || ($item['label'] === 'Websites' && request()->is('sites/*'))); ?>
                    <a
                        href="<?php echo e($item['href']); ?>"
                        <?php if($active): ?> aria-current="page" <?php endif; ?>
                        class="<?php echo e($active ? 'text-accent-2' : 'text-muted hover:text-text'); ?> flex min-h-11 flex-col items-center justify-center gap-1 rounded-xl text-[11px] font-medium transition-colors duration-200"
                    >
                        <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['name' => $item['icon'],'class' => 'size-[19px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'class' => 'size-[19px]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $attributes = $__attributesOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__attributesOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal99e3095fe204bf0a105d1301124943c8)): ?>
<?php $component = $__componentOriginal99e3095fe204bf0a105d1301124943c8; ?>
<?php unset($__componentOriginal99e3095fe204bf0a105d1301124943c8); ?>
<?php endif; ?>
                        <span><?php echo e($item['label']); ?></span>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </nav>
    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
