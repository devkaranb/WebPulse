<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPolling): ?>
    <div wire:poll.2s>
<?php else: ?>
    <div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPolling): ?>
        <?php
            $steps = [
                'Fetching homepage',
                'Checking SEO',
                'Checking security',
                'Checking mobile readiness',
                'Checking homepage links',
                'Checking performance and accessibility',
                'Finishing report',
            ];
            $currentStep = $scan->current_step ?: 'Waiting in queue';
            $currentIndex = collect($steps)->search(fn (string $step): bool => str_contains($currentStep, $step));
            $currentIndex = $currentIndex === false ? -1 : $currentIndex;
        ?>
        <section class="mx-auto max-w-3xl py-8 sm:py-14" aria-labelledby="scan-progress-title">
            <a href="<?php echo e(route('sites.show', $scan->website)); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-lg text-sm text-muted transition hover:text-text">
                <span aria-hidden="true">←</span> <?php echo e($scan->website->name); ?>

            </a>
            <div class="wp-card mt-4 overflow-hidden p-5 sm:p-8">
                <div class="text-center">
                    <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">Live scan</p>
                    <h1 id="scan-progress-title" class="mt-2 font-heading text-2xl font-semibold tracking-tight text-text sm:text-3xl">
                        <?php echo e($scan->status === 'queued' ? 'Your scan is queued' : 'Checking your website'); ?>

                    </h1>
                    <p class="mx-auto mt-2 max-w-md break-all text-sm leading-6 text-muted"><?php echo e($scan->website->url); ?></p>
                    <div class="mt-7 flex justify-center">
                        <?php if (isset($component)) { $__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.score-ring','data' => ['score' => $scan->progress,'size' => 148,'label' => 'Scan progress']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('score-ring'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['score' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($scan->progress),'size' => 148,'label' => 'Scan progress']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d)): ?>
<?php $attributes = $__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d; ?>
<?php unset($__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d)): ?>
<?php $component = $__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d; ?>
<?php unset($__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d); ?>
<?php endif; ?>
                    </div>
                    <p class="mt-4 text-sm font-medium text-text" aria-live="polite"><?php echo e($currentStep); ?></p>
                    <p class="mt-1 text-xs text-muted">You can leave this page; the scan will continue in the background.</p>
                </div>

                <ol class="mx-auto mt-8 max-w-xl space-y-2" aria-label="Scan steps">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $isCurrent = $scan->status === 'running' && $currentIndex === $index;
                            $isDone = $scan->status === 'running' && $currentIndex > $index;
                        ?>
                        <li class="flex min-h-12 items-center gap-3 rounded-xl px-3 py-2 <?php echo e($isCurrent ? 'border border-accent/20 bg-accent/5' : 'border border-transparent'); ?>">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full <?php echo e($isDone ? 'bg-good/10 text-good' : ($isCurrent ? 'bg-accent/15 text-accent-2' : 'bg-surface-2 text-muted')); ?>" aria-hidden="true">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDone): ?>
                                    ✓
                                <?php elseif($isCurrent): ?>
                                    <span class="size-2 rounded-full bg-current"></span>
                                <?php else: ?>
                                    <span class="size-1.5 rounded-full bg-current"></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <span class="min-w-0 flex-1 text-sm <?php echo e($isCurrent ? 'font-medium text-text' : ($isDone ? 'text-muted' : 'text-muted/80')); ?>"><?php echo e($step); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCurrent): ?>
                                <span class="font-mono text-[10px] uppercase tracking-wide text-accent-2">Now</span>
                            <?php elseif($isDone): ?>
                                <span class="text-xs text-good">Done</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ol>
            </div>
        </section>
    <?php elseif($scan->status === 'failed'): ?>
        <section class="mx-auto max-w-2xl py-8 sm:py-14" aria-labelledby="scan-failed-title">
            <a href="<?php echo e(route('sites.show', $scan->website)); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-lg text-sm text-muted transition hover:text-text">
                <span aria-hidden="true">←</span> <?php echo e($scan->website->name); ?>

            </a>
            <div class="wp-card mt-4 p-5 sm:p-8">
                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['status' => 'failed','label' => 'Scan could not finish']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'failed','label' => 'Scan could not finish']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
                <h1 id="scan-failed-title" class="mt-4 font-heading text-2xl font-semibold text-text">We couldn’t complete this scan</h1>
                <p class="mt-2 [overflow-wrap:anywhere] text-sm leading-6 text-muted"><?php echo e($scan->error ?: 'The homepage could not be checked. Confirm the URL is public and try again later.'); ?></p>
                <p class="mt-3 break-all rounded-xl border border-border bg-bg/60 p-3 font-mono text-xs text-muted"><?php echo e($scan->website->url); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($actionMessage): ?>
                    <p class="mt-4 rounded-xl border border-ok/20 bg-ok/5 px-4 py-3 text-sm text-ok" role="status"><?php echo e($actionMessage); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'button','wire:click' => 'scanAgain','wire:loading.attr' => 'disabled','wire:target' => 'scanAgain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'scanAgain','wire:loading.attr' => 'disabled','wire:target' => 'scanAgain']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <span wire:loading.remove wire:target="scanAgain">Try again</span>
                        <span wire:loading wire:target="scanAgain">Queueing scan…</span>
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
                    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('sites.show', $scan->website),'variant' => 'secondary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('sites.show', $scan->website)),'variant' => 'secondary']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Website history <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="py-4 sm:py-8" aria-labelledby="report-title">
            <a href="<?php echo e(route('sites.show', $scan->website)); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-lg text-sm text-muted transition hover:text-text">
                <span aria-hidden="true">←</span> <?php echo e($scan->website->name); ?>

            </a>

            <div class="wp-card mt-4 overflow-hidden">
                <div class="grid gap-6 p-5 sm:grid-cols-[auto_1fr] sm:items-center sm:p-7">
                    <div class="flex justify-center sm:justify-start">
                        <?php if (isset($component)) { $__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.score-ring','data' => ['score' => $scan->overall_score,'size' => 150,'label' => 'Overall website health score']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('score-ring'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['score' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($scan->overall_score),'size' => 150,'label' => 'Overall website health score']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d)): ?>
<?php $attributes = $__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d; ?>
<?php unset($__attributesOriginal1b0da3d624c9a2f05ba16c221cb0a82d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d)): ?>
<?php $component = $__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d; ?>
<?php unset($__componentOriginal1b0da3d624c9a2f05ba16c221cb0a82d); ?>
<?php endif; ?>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <?php if (isset($component)) { $__componentOriginald52ffb795679e4442c150fd09ee85301 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald52ffb795679e4442c150fd09ee85301 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.grade-chip','data' => ['score' => $scan->overall_score]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('grade-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['score' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($scan->overall_score)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald52ffb795679e4442c150fd09ee85301)): ?>
<?php $attributes = $__attributesOriginald52ffb795679e4442c150fd09ee85301; ?>
<?php unset($__attributesOriginald52ffb795679e4442c150fd09ee85301); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald52ffb795679e4442c150fd09ee85301)): ?>
<?php $component = $__componentOriginald52ffb795679e4442c150fd09ee85301; ?>
<?php unset($__componentOriginald52ffb795679e4442c150fd09ee85301); ?>
<?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPartial): ?>
                                <span class="inline-flex min-h-7 items-center rounded-full border border-ok/20 bg-ok/10 px-2.5 py-1 text-xs font-medium text-ok">Partial scan</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <h1 id="report-title" class="mt-3 font-heading text-2xl font-semibold tracking-tight text-text sm:text-3xl">Website health report</h1>
                        <p class="mt-2 break-all text-sm leading-6 text-muted"><?php echo e($scan->website->url); ?></p>
                        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-xs text-muted">
                            <span>Scanned <time datetime="<?php echo e($scan->finished_at?->toIso8601String()); ?>" title="<?php echo e($scan->finished_at?->format('M j, Y g:i:s A')); ?>"><?php echo e($scan->finished_at?->diffForHumans() ?? $scan->created_at->diffForHumans()); ?></time></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($durationSeconds !== null): ?>
                                <span>Duration <?php echo e($durationSeconds); ?>s</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span><?php echo e(collect($scan->category_scores ?? [])->where('status', 'checked')->count()); ?> of <?php echo e(count(config('webpulse.categories', []))); ?> categories scored</span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($actionMessage): ?>
                <p class="mt-4 rounded-xl border border-accent/20 bg-accent/5 px-4 py-3 text-sm text-accent-2" role="status"><?php echo e($actionMessage); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <section class="mt-8" aria-labelledby="category-results-title">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 id="category-results-title" class="font-heading text-xl font-semibold text-text">Category results</h2>
                        <p class="mt-1 text-sm text-muted">Scores include only checks that actually ran.</p>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $categoryFindings = $data['findings'];
                            $fails = $categoryFindings->where('status', 'fail')->count();
                            $warnings = $categoryFindings->where('status', 'warn')->count();
                            $notChecked = $categoryFindings->firstWhere('status', 'not_checked');
                        ?>
                        <a href="#findings-<?php echo e($category); ?>" class="wp-card min-w-0 p-4 transition hover:border-border-hi">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-border bg-surface-2 text-accent-2">
                                        <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['name' => $category,'class' => 'size-[18px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category),'class' => 'size-[18px]']); ?>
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
                                    <span class="truncate text-sm font-semibold text-text"><?php echo e(ucfirst($category)); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['score'] !== null): ?>
                                    <span class="font-mono text-xl font-medium text-text"><?php echo e($data['score']); ?></span>
                                <?php else: ?>
                                    <span class="rounded-full border border-dashed border-border-hi px-2.5 py-1 text-xs text-muted">Not checked</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-3 text-xs">
                                <span class="text-bad"><?php echo e($fails); ?> <?php echo e(\Illuminate\Support\Str::plural('fail', $fails)); ?></span>
                                <span class="text-ok"><?php echo e($warnings); ?> <?php echo e(\Illuminate\Support\Str::plural('warning', $warnings)); ?></span>
                            </div>
                            <?php if(! empty($data['metadata'])): ?>
                                <dl class="mt-3 space-y-1.5 border-t border-border pt-3">
                                    <?php foreach($data['metadata'] as $metric => $value): ?>
                                        <div class="flex items-start justify-between gap-3 text-xs">
                                            <dt class="text-muted"><?php echo e($metric); ?></dt>
                                            <dd class="text-right font-mono text-text"><?php echo e($value); ?></dd>
                                        </div>
                                    <?php endforeach; ?>
                                </dl>
                            <?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['score'] === null && $notChecked): ?>
                                <p class="mt-2 line-clamp-2 text-xs leading-5 text-muted"><?php echo e($notChecked->detail ?: $notChecked->title); ?></p>
                            <?php elseif($data['score'] === null): ?>
                                <p class="mt-2 text-xs leading-5 text-muted">No usable category result was returned.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>

            <section class="mt-8 rounded-2xl border border-accent/20 bg-gradient-to-br from-accent/10 via-surface to-surface p-5 sm:p-6" aria-labelledby="ai-summary-title">
                <div class="flex items-center gap-2">
                    <span class="grid size-8 place-items-center rounded-xl border border-accent/20 bg-accent/10 text-accent-2" aria-hidden="true">✦</span>
                    <h2 id="ai-summary-title" class="font-heading text-lg font-semibold text-text">AI summary</h2>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($scan->ai_status === 'done' && $scan->ai_summary): ?>
                    <p class="mt-4 max-w-3xl [overflow-wrap:anywhere] text-sm leading-7 text-text"><?php echo e($scan->ai_summary); ?></p>
                <?php elseif($scan->ai_status === 'pending' || $scan->ai_status === 'running'): ?>
                    <div class="mt-4 max-w-2xl space-y-3" aria-label="AI summary loading">
                        <?php if (isset($component)) { $__componentOriginal31de594fa8b31c89482b92f93a0b9eeb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31de594fa8b31c89482b92f93a0b9eeb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.skeleton','data' => ['lines' => 3]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('skeleton'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['lines' => 3]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31de594fa8b31c89482b92f93a0b9eeb)): ?>
<?php $attributes = $__attributesOriginal31de594fa8b31c89482b92f93a0b9eeb; ?>
<?php unset($__attributesOriginal31de594fa8b31c89482b92f93a0b9eeb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31de594fa8b31c89482b92f93a0b9eeb)): ?>
<?php $component = $__componentOriginal31de594fa8b31c89482b92f93a0b9eeb; ?>
<?php unset($__componentOriginal31de594fa8b31c89482b92f93a0b9eeb); ?>
<?php endif; ?>
                    </div>
                <?php elseif($scan->ai_status === 'failed'): ?>
                    <p class="mt-3 text-sm leading-6 text-muted">AI analysis is temporarily unavailable. Your score and scan findings are still ready.</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('webpulse.ai.enabled')): ?>
                        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'button','class' => 'mt-4','wire:click' => 'retryAi','wire:loading.attr' => 'disabled','wire:target' => 'retryAi']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','class' => 'mt-4','wire:click' => 'retryAi','wire:loading.attr' => 'disabled','wire:target' => 'retryAi']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <span wire:loading.remove wire:target="retryAi">Retry AI analysis</span>
                            <span wire:loading wire:target="retryAi">Queueing retry…</span>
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
                <?php else: ?>
                    <p class="mt-3 text-sm leading-6 text-muted">AI-generated summaries are currently disabled. Your score and findings are based on checks that ran for this scan.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($scan->ai_recommendations ?? []) > 0): ?>
                <section class="mt-8" aria-labelledby="recommendations-title">
                    <div>
                        <p class="font-mono text-[10px] font-medium uppercase tracking-[0.16em] text-accent-2">Prioritized actions</p>
                        <h2 id="recommendations-title" class="mt-1 font-heading text-xl font-semibold text-text">Fix first</h2>
                    </div>
                    <div class="mt-4 space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $scan->ai_recommendations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $recommendation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $relatedFinding = $scan->findings->firstWhere('check_key', $recommendation['finding_key'] ?? null);
                                $priorityClass = match ($recommendation['priority'] ?? '') {
                                    'high' => 'border-bad/20 bg-bad/10 text-bad',
                                    'medium' => 'border-ok/20 bg-ok/10 text-ok',
                                    default => 'border-info/20 bg-info/10 text-info',
                                };
                            ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($relatedFinding): ?>
                                <article <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'recommendation-'.e($index).''; ?>wire:key="recommendation-<?php echo e($index); ?>" x-data="{ open: false }" class="wp-card p-4 sm:p-5">
                                    <div class="flex items-start gap-3">
                                        <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-border bg-surface-2 text-accent-2">
                                            <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['name' => $relatedFinding->category,'class' => 'size-[18px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($relatedFinding->category),'class' => 'size-[18px]']); ?>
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
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="rounded-full border px-2 py-1 text-[10px] font-semibold uppercase <?php echo e($priorityClass); ?>"><?php echo e($recommendation['priority'] ?? 'low'); ?> priority</span>
                                                <span class="text-xs text-muted"><?php echo e($recommendation['effort'] ?? 'medium'); ?> effort</span>
                                            </div>
                                            <h3 class="mt-2 [overflow-wrap:anywhere] text-sm font-semibold text-text"><?php echo e($recommendation['title']); ?></h3>
                                            <p class="mt-1 [overflow-wrap:anywhere] text-sm leading-6 text-muted"><?php echo e($recommendation['why']); ?></p>
                                            <button type="button" class="mt-3 inline-flex min-h-11 items-center gap-2 text-sm font-medium text-accent-2 hover:text-text" @click="open = ! open" :aria-expanded="open.toString()">
                                                <span x-text="open ? 'Hide fix' : 'How to fix'"></span>
                                                <span aria-hidden="true" x-text="open ? '−' : '+'"></span>
                                            </button>
                                            <div x-cloak x-show="open" x-transition.opacity class="rounded-xl border border-border bg-bg/60 p-3">
                                                <p class="[overflow-wrap:anywhere] text-sm leading-6 text-text"><?php echo e($recommendation['how']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </section>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <section class="mt-8" aria-labelledby="findings-title">
                <div>
                    <h2 id="findings-title" class="font-heading text-xl font-semibold text-text">All findings</h2>
                    <p class="mt-1 text-sm text-muted">Evidence is shown as escaped text; scanned HTML is never rendered.</p>
                </div>
                <div class="sticky top-16 z-10 mt-4 -mx-4 border-y border-border bg-bg/90 px-4 py-3 backdrop-blur-xl sm:static sm:mx-0 sm:rounded-xl sm:border sm:bg-surface/90 sm:px-3">
                    <div class="flex gap-2 overflow-x-auto pb-1" role="group" aria-label="Filter findings by status">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['all' => 'All', 'fail' => 'Fail', 'warn' => 'Warn', 'pass' => 'Pass', 'info' => 'Info', 'not_checked' => 'Not checked']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button
                                type="button"
                                wire:click="setStatusFilter('<?php echo e($filter); ?>')"
                                aria-pressed="<?php echo e($statusFilter === $filter ? 'true' : 'false'); ?>"
                                class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-xl border px-3 text-xs font-medium transition <?php echo e($statusFilter === $filter ? 'border-accent/40 bg-accent/15 text-text' : 'border-border bg-surface text-muted hover:text-text'); ?>"
                            >
                                <?php echo e($label); ?> <span class="font-mono text-[10px]"><?php echo e($availableStatuses[$filter]); ?></span>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($groupedFindings->isEmpty()): ?>
                    <div class="wp-card mt-4 p-5 text-sm text-muted">
                        No findings match this filter.
                    </div>
                <?php else: ?>
                    <div class="mt-4 space-y-5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $groupedFindings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryFindings): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <section id="findings-<?php echo e($category); ?>" class="scroll-mt-24" aria-labelledby="finding-category-<?php echo e($category); ?>">
                                <div class="mb-2 flex items-center gap-2">
                                    <?php if (isset($component)) { $__componentOriginal99e3095fe204bf0a105d1301124943c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e3095fe204bf0a105d1301124943c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.category-icon','data' => ['name' => $category,'class' => 'size-4 text-accent-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('category-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category),'class' => 'size-4 text-accent-2']); ?>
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
                                    <h3 id="finding-category-<?php echo e($category); ?>" class="text-sm font-semibold text-text"><?php echo e(ucfirst($category)); ?></h3>
                                    <span class="font-mono text-xs text-muted"><?php echo e($categoryFindings->count()); ?></span>
                                </div>
                                <div class="space-y-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categoryFindings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <article <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'finding-'.e($finding->id).''; ?>wire:key="finding-<?php echo e($finding->id); ?>" x-data="{ open: false }" class="wp-card overflow-hidden">
                                            <button type="button" class="flex min-h-14 w-full items-center gap-3 px-4 py-3 text-left" @click="open = ! open" :aria-expanded="open.toString()">
                                                <span class="grid size-8 shrink-0 place-items-center rounded-lg <?php echo e(match($finding->status) {
                                                    'pass' => 'bg-good/10 text-good',
                                                    'warn' => 'bg-ok/10 text-ok',
                                                    'fail' => 'bg-bad/10 text-bad',
                                                    'info' => 'bg-info/10 text-info',
                                                    default => 'bg-surface-2 text-muted',
                                                }); ?>" aria-hidden="true">
                                                    <?php echo e(match($finding->status) {
                                                        'pass' => '✓',
                                                        'warn' => '!',
                                                        'fail' => '×',
                                                        'info' => 'i',
                                                        default => '—',
                                                    }); ?>

                                                </span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="block [overflow-wrap:anywhere] text-sm font-medium text-text"><?php echo e($finding->title); ?></span>
                                                    <span class="mt-0.5 block break-all font-mono text-[10px] text-muted"><?php echo e($finding->check_key); ?></span>
                                                </span>
                                                <?php if (isset($component)) { $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-chip','data' => ['status' => $finding->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($finding->status)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $attributes = $__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__attributesOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0)): ?>
<?php $component = $__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0; ?>
<?php unset($__componentOriginalc07a8b4be83d597c8cc2ec475a18cbe0); ?>
<?php endif; ?>
                                                <span class="shrink-0 text-muted" aria-hidden="true" x-text="open ? '−' : '+'"></span>
                                            </button>
                                            <div x-cloak x-show="open" x-transition.opacity class="border-t border-border px-4 py-4 sm:pl-[3.75rem]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finding->detail): ?>
                                                    <p class="[overflow-wrap:anywhere] text-sm leading-6 text-muted"><?php echo e($finding->detail); ?></p>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_array($finding->evidence) && $finding->evidence !== []): ?>
                                                    <details class="mt-3">
                                                        <summary class="min-h-11 cursor-pointer py-2 text-xs font-medium text-accent-2">View evidence</summary>
                                                        <pre class="max-h-64 max-w-full overflow-auto whitespace-pre-wrap [overflow-wrap:anywhere] rounded-xl border border-border bg-bg p-3 font-mono text-[11px] leading-5 text-muted"><?php echo e(json_encode($finding->evidence, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE)); ?></pre>
                                                    </details>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </article>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </section>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            <footer class="mt-10 flex flex-col gap-3 border-t border-border pt-5 sm:flex-row sm:items-center sm:justify-between">
                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => route('sites.show', $scan->website),'variant' => 'secondary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('sites.show', $scan->website)),'variant' => 'secondary']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Back to website <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                <div class="flex flex-col gap-2 sm:items-end">
                    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'button','wire:click' => 'scanAgain','wire:loading.attr' => 'disabled','wire:target' => 'scanAgain','disabled' => ! $canScanAgain]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'scanAgain','wire:loading.attr' => 'disabled','wire:target' => 'scanAgain','disabled' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(! $canScanAgain)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <span wire:loading.remove wire:target="scanAgain">Scan again</span>
                        <span wire:loading wire:target="scanAgain">Queueing scan…</span>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $canScanAgain && $scanAgainReason): ?>
                        <span class="text-xs text-muted"><?php echo e($scanAgainReason); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </footer>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
