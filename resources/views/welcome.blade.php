<?php if (isset($component)) { $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.public','data' => ['title' => 'Know how healthy your website really is','description' => 'Scan your website for performance, accessibility, SEO, security, broken links, and mobile basics. Get a scored report with prioritized findings. AI summaries are currently disabled.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Know how healthy your website really is','description' => 'Scan your website for performance, accessibility, SEO, security, broken links, and mobile basics. Get a scored report with prioritized findings. AI summaries are currently disabled.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="overflow-hidden">
        <header class="relative z-10 border-b border-border/80 bg-bg/75 backdrop-blur-xl">
            <nav aria-label="Main navigation" class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="<?php echo e(route('home')); ?>" class="inline-flex min-h-11 shrink-0 items-center gap-2.5 rounded-lg text-text" aria-label="WebPulse home">
                    <span class="grid size-8 place-items-center rounded-xl bg-accent/15 text-accent-2 ring-1 ring-inset ring-accent/25">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true">
                            <path d="M3.5 12h4l2.2-6 4.1 12 2.2-6h4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="font-heading text-base font-semibold tracking-tight">WebPulse</span>
                </a>

                <div class="hidden items-center gap-7 md:flex">
                    <a href="#checks" class="min-h-11 py-3 text-sm text-muted transition hover:text-text">What we check</a>
                    <a href="#how-it-works" class="min-h-11 py-3 text-sm text-muted transition hover:text-text">How it works</a>
                    <a href="#free-plan" class="min-h-11 py-3 text-sm text-muted transition hover:text-text">Free plan</a>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('dashboard'),'variant' => 'secondary','class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('dashboard')),'variant' => 'secondary','class' => 'shrink-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Open dashboard <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('auth.google.redirect'),'class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('auth.google.redirect')),'class' => 'shrink-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Continue with Google <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>
        </header>

        <main>
            <section class="relative isolate">
                <div class="wp-hero-grid pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
                <div class="pointer-events-none absolute left-1/2 top-[-12rem] -z-10 size-[34rem] -translate-x-1/2 rounded-full bg-accent/15 blur-[120px]" aria-hidden="true"></div>
                <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 pb-20 pt-16 sm:px-6 sm:pb-24 sm:pt-20 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10 lg:px-8 lg:pb-32 lg:pt-28">
                    <div class="max-w-2xl" data-reveal>
                        <div class="inline-flex items-center gap-2 rounded-full border border-border-hi bg-surface/75 px-3 py-1.5 text-xs font-medium text-muted">
                            <span class="size-1.5 rounded-full bg-good" aria-hidden="true"></span>
                            Website health, made clear
                        </div>
                        <h1 class="mt-6 max-w-[13ch] font-heading text-[2.75rem] font-semibold leading-[1.04] tracking-[-0.055em] text-text sm:text-6xl lg:text-[4.25rem]">
                            Know how healthy your website really is.
                        </h1>
                        <p class="mt-6 max-w-xl text-base leading-7 text-muted sm:text-lg sm:leading-8">
                            One focused scan for the issues that matter across performance, accessibility, SEO, security, links, and mobile basics.
                        </p>
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('dashboard'),'class' => 'w-full sm:w-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('dashboard')),'class' => 'w-full sm:w-auto']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    Go to your dashboard
                                    <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true">
                                        <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                            <?php else: ?>
                                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('auth.google.redirect'),'class' => 'w-full sm:w-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('auth.google.redirect')),'class' => 'w-full sm:w-auto']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    Continue with Google
                                    <svg viewBox="0 0 20 20" class="size-4" fill="none" aria-hidden="true">
                                        <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <a href="#how-it-works" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-border-hi bg-surface/70 px-4 py-2 text-sm font-medium text-text transition hover:bg-surface-2">
                                See how it works
                            </a>
                        </div>
                        <p class="mt-4 text-xs leading-5 text-muted">Free during launch · No card required · One-page scan</p>
                    </div>

                    <div class="relative mx-auto w-full max-w-[34rem]" data-reveal>
                        <div class="absolute -inset-5 rounded-[2rem] bg-accent/10 blur-2xl" aria-hidden="true"></div>
                        <article class="wp-card relative overflow-hidden rounded-[1.5rem] p-4 shadow-2xl shadow-black/30 sm:p-6" aria-label="Sample report illustration">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-accent-2/20 bg-accent-2/10 px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em] text-accent-2">Sample report</span>
                                    <p class="mt-3 truncate text-sm font-medium text-text">northstar.example</p>
                                    <p class="mt-1 text-xs text-muted">Illustrative preview · not a real scan</p>
                                </div>
                                <span class="hidden rounded-full border border-border bg-surface-2 px-2.5 py-1 text-[11px] text-muted sm:inline-flex">Preview only</span>
                            </div>

                            <div class="mt-7 grid grid-cols-[auto_1fr] items-center gap-5 sm:gap-7">
                                <div class="relative grid size-28 shrink-0 place-items-center sm:size-32">
                                    <svg viewBox="0 0 120 120" class="absolute inset-0 size-full" fill="none" aria-hidden="true">
                                        <circle cx="60" cy="60" r="51" stroke="var(--border-hi)" stroke-width="5"/>
                                        <circle class="wp-landing-ring" cx="60" cy="60" r="51" stroke="var(--good)" stroke-width="5" stroke-linecap="round" stroke-dasharray="276 321" transform="rotate(-90 60 60)"/>
                                    </svg>
                                    <div class="text-center">
                                        <p class="font-mono text-3xl font-semibold tracking-tight text-text">86</p>
                                        <p class="mt-0.5 text-[10px] text-muted">out of 100</p>
                                    </div>
                                </div>
                                <div class="min-w-0 space-y-3.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                                        ['Performance', '72%', 'var(--accent-2)'],
                                        ['SEO', '88%', 'var(--accent)'],
                                        ['Security', '94%', 'var(--good)'],
                                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $width, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div>
                                            <div class="mb-1.5 flex items-center justify-between gap-2 text-[11px]">
                                                <span class="truncate text-muted"><?php echo e($label); ?></span>
                                                <span class="font-mono text-text"><?php echo e($width); ?></span>
                                            </div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-surface-2">
                                                <span class="wp-sample-bar block h-full rounded-full" style="--bar-width: <?php echo e($width); ?>; --bar-color: <?php echo e($color); ?>"></span>
                                            </div>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>

                            <div class="mt-6 border-t border-border pt-5">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <p class="text-xs font-medium text-text">Example findings</p>
                                    <span class="text-[10px] text-muted">Illustrative only</span>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2.5 rounded-xl border border-border bg-bg/50 px-3 py-2.5">
                                        <span class="size-1.5 shrink-0 rounded-full bg-ok" aria-hidden="true"></span>
                                        <span class="min-w-0 flex-1 truncate text-xs text-muted">Page title could be more descriptive</span>
                                        <span class="text-[10px] text-ok">Example</span>
                                    </div>
                                    <div class="flex items-center gap-2.5 rounded-xl border border-border bg-bg/50 px-3 py-2.5">
                                        <span class="size-1.5 shrink-0 rounded-full bg-good" aria-hidden="true"></span>
                                        <span class="min-w-0 flex-1 truncate text-xs text-muted">Secure connection detected</span>
                                        <span class="text-[10px] text-good">Example</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <p class="mt-3 text-center text-[11px] text-muted">Sample interface only — scores and findings above are not scan results.</p>
                    </div>
                </div>
            </section>

            <section id="how-it-works" class="border-y border-border bg-surface/45">
                <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                    <div class="max-w-xl" data-reveal>
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">A clearer next step</p>
                        <h2 class="mt-3 font-heading text-2xl font-semibold tracking-[-0.035em] text-text sm:text-3xl">From URL to useful, in three steps.</h2>
                    </div>
                    <div class="mt-9 grid gap-4 md:grid-cols-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                            ['01', 'Add your site', 'Enter a public website URL. No ownership verification is required.'],
                            ['02', 'We scan it', 'A background scan checks the homepage and runs available PageSpeed audits.'],
                            ['03', 'Fix what matters', 'Review the scored findings and prioritize follow-up work. AI summaries are currently disabled.'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$number, $title, $description]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <article class="wp-card relative p-5 sm:p-6" data-reveal>
                                <span class="font-mono text-xs tracking-[0.12em] text-accent-2"><?php echo e($number); ?></span>
                                <h3 class="mt-4 font-heading text-base font-semibold text-text"><?php echo e($title); ?></h3>
                                <p class="mt-2 text-sm leading-6 text-muted"><?php echo e($description); ?></p>
                            </article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </section>

            <section id="checks" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-xl">
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">What we check</p>
                        <h2 class="mt-3 font-heading text-2xl font-semibold tracking-[-0.035em] text-text sm:text-3xl">The essentials, in one report.</h2>
                    </div>
                    <p class="max-w-sm text-sm leading-6 text-muted">Checks run against the homepage. Performance and accessibility use Google PageSpeed Insights when available.</p>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                        ['performance', 'Performance', 'PageSpeed Insights performance score and available lab metrics.'],
                        ['accessibility', 'Accessibility', 'PageSpeed accessibility score and available audit findings.'],
                        ['seo', 'SEO', 'Homepage metadata, headings, robots, sitemap, images, and structured data.'],
                        ['security', 'Security', 'HTTPS, TLS certificate details, security headers, and mixed content.'],
                        ['links', 'Broken links', 'A capped sample of links found on the homepage.'],
                        ['mobile', 'Mobile basics', 'Viewport configuration and available mobile audit signals.'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $description]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article class="wp-card group relative min-h-40 overflow-hidden p-5 transition duration-200 ease-out hover:-translate-y-0.5 hover:border-border-hi sm:p-6" data-reveal>
                            <div class="flex items-center justify-between gap-3">
                                <span class="grid size-10 place-items-center rounded-xl border border-border bg-surface-2 text-accent-2">
                                    <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['name' => $icon,'class' => 'size-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'class' => 'size-5']); ?>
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
                                </span>
                                <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-muted">Homepage</span>
                            </div>
                            <h3 class="mt-5 font-heading text-base font-semibold text-text"><?php echo e($title); ?></h3>
                            <p class="mt-2 text-sm leading-6 text-muted"><?php echo e($description); ?></p>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>

            <section class="border-y border-border bg-surface/45">
                <div class="mx-auto grid max-w-7xl items-center gap-9 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-2 lg:px-8">
                    <div>
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">Recommendations with context</p>
                        <h2 class="mt-3 max-w-lg font-heading text-2xl font-semibold tracking-[-0.035em] text-text sm:text-3xl">Know what to fix first, and why.</h2>
                        <p class="mt-4 max-w-lg text-sm leading-6 text-muted">
                            Scores and findings come from deterministic checks. AI summaries and recommendations are currently disabled.
                        </p>
                    </div>
                    <article class="wp-card mx-auto w-full max-w-xl p-5 sm:p-6" aria-label="Illustrative recommendation examples" data-reveal>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="inline-flex rounded-full border border-accent/25 bg-accent/10 px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em] text-accent-2">Sample content</span>
                                <h3 class="mt-3 font-heading text-base font-semibold text-text">Fix first</h3>
                            </div>
                            <span class="grid size-9 place-items-center rounded-xl border border-border bg-surface-2 text-accent-2" aria-hidden="true">
                                <svg viewBox="0 0 20 20" class="size-4" fill="none">
                                    <path d="m10 2 1.8 5.2L17 9l-5.2 1.8L10 16l-1.8-5.2L3 9l5.2-1.8L10 2Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                                    <path d="m16 13 .9 2.1L19 16l-2.1.9L16 19l-.9-2.1L13 16l2.1-.9L16 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                        </div>
                        <div class="mt-5 space-y-3">
                            <div class="rounded-xl border border-border bg-bg/50 p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-bad/20 bg-bad/10 px-2 py-1 text-[10px] font-medium text-bad">Example · High</span>
                                    <span class="text-[10px] text-muted">SEO · illustrative</span>
                                </div>
                                <p class="mt-2.5 text-sm font-medium text-text">Add a descriptive page title</p>
                                <p class="mt-1 text-xs leading-5 text-muted">Hypothetical example only. AI-generated recommendations are currently disabled.</p>
                            </div>
                            <div class="rounded-xl border border-border bg-bg/50 p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-ok/20 bg-ok/10 px-2 py-1 text-[10px] font-medium text-ok">Example · Medium</span>
                                    <span class="text-[10px] text-muted">Performance · illustrative</span>
                                </div>
                                <p class="mt-2.5 text-sm font-medium text-text">Review large page images</p>
                                <p class="mt-1 text-xs leading-5 text-muted">Sample copy only — no website was scanned to create this card.</p>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <?php ($freePlan = config('webpulse.plans.free')); ?>
            <section id="free-plan" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="wp-card relative overflow-hidden p-6 sm:p-9 lg:p-10" data-reveal>
                    <div class="pointer-events-none absolute -right-20 -top-32 size-80 rounded-full bg-accent/10 blur-3xl" aria-hidden="true"></div>
                    <div class="relative grid gap-8 md:grid-cols-[1fr_auto] md:items-center">
                        <div class="max-w-xl">
                            <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">Free during launch</p>
                            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-[-0.035em] text-text sm:text-3xl">A useful starting point. No pricing tricks.</h2>
                            <p class="mt-3 text-sm leading-6 text-muted">The current free plan limits are shown here directly from app configuration.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3 md:min-w-72">
                            <div class="rounded-xl border border-border bg-bg/65 p-4">
                                <p class="font-mono text-2xl font-semibold text-text"><?php echo e($freePlan['max_sites']); ?></p>
                                <p class="mt-1 text-xs leading-5 text-muted">websites</p>
                            </div>
                            <div class="rounded-xl border border-border bg-bg/65 p-4">
                                <p class="font-mono text-2xl font-semibold text-text"><?php echo e($freePlan['max_scans_per_day']); ?></p>
                                <p class="mt-1 text-xs leading-5 text-muted">scans per day</p>
                            </div>
                        </div>
                    </div>
                    <div class="relative mt-7">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('dashboard'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Open your dashboard <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                        <?php else: ?>
                            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('auth.google.redirect')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('auth.google.redirect'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Continue with Google <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-border bg-bg">
            <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 py-7 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <div>
                    <a href="<?php echo e(route('home')); ?>" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-text">
                        <span class="grid size-7 place-items-center rounded-lg bg-accent/15 text-accent-2">
                            <svg viewBox="0 0 24 24" class="size-4" fill="none" aria-hidden="true">
                                <path d="M3.5 12h4l2.2-6 4.1 12 2.2-6h4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        WebPulse
                    </a>
                    <p class="mt-1 text-xs leading-5 text-muted">A light, identified homepage scan with a capped sample of link checks.</p>
                </div>
                <nav aria-label="Legal" class="flex items-center gap-2">
                    <a href="<?php echo e(route('privacy')); ?>" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm text-muted transition hover:text-text">Privacy</a>
                    <a href="<?php echo e(route('terms')); ?>" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm text-muted transition hover:text-text">Terms</a>
                </nav>
            </div>
        </footer>
    </div>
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
