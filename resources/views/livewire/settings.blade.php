<section class="py-4 sm:py-8" aria-labelledby="settings-title">
    <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">Workspace</p>
    <div class="mt-2">
        <h1 id="settings-title" class="font-heading text-3xl font-semibold tracking-[-0.04em] text-text">Settings</h1>
        <p class="mt-2 text-sm leading-6 text-muted">Manage your account and review your plan usage.</p>
    </div>

    <div class="mt-7 grid grid-cols-1 gap-4 xl:grid-cols-[1.2fr_1fr]">
        <section class="wp-card min-w-0 p-5 sm:p-6" aria-labelledby="account-details-title">
            <div class="flex items-center gap-3">
                <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-full border border-border-hi bg-surface-2 font-medium text-text">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->avatar_url): ?>
                        <img src="<?php echo e($user->avatar_url); ?>" alt="" class="size-full object-cover" referrerpolicy="no-referrer">
                    <?php else: ?>
                        <?php echo e(mb_strtoupper(mb_substr($user->name, 0, 1))); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </span>
                <div class="min-w-0">
                    <h2 id="account-details-title" class="font-heading text-lg font-semibold text-text">Account information</h2>
                    <p class="mt-0.5 text-xs text-muted">Signed in with Google</p>
                </div>
            </div>

            <dl class="mt-6 divide-y divide-border">
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Name</dt>
                    <dd class="break-words text-sm text-text sm:text-right"><?php echo e($user->name); ?></dd>
                </div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Email</dt>
                    <dd class="break-all text-sm text-text sm:text-right"><?php echo e($user->email); ?></dd>
                </div>
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Member since</dt>
                    <dd class="text-sm text-text sm:text-right">
                        <time datetime="<?php echo e($user->created_at->toDateString()); ?>"><?php echo e($user->created_at->format('M j, Y')); ?></time>
                    </dd>
                </div>
            </dl>
        </section>

        <section class="wp-card p-5 sm:p-6" aria-labelledby="plan-usage-title">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="plan-usage-title" class="font-heading text-lg font-semibold text-text">Plan and usage</h2>
                    <p class="mt-1 text-sm text-muted">Your current limits and remaining usage.</p>
                </div>
                <span class="inline-flex min-h-8 items-center rounded-full border border-accent/20 bg-accent/10 px-3 py-1 text-xs font-semibold text-accent-2">
                    <?php echo e($plan['name']); ?> plan
                </span>
            </div>

            <dl class="mt-5 space-y-5">
                <div>
                    <div class="flex items-baseline justify-between gap-3">
                        <dt class="text-sm font-medium text-text">Websites</dt>
                        <dd class="font-mono text-xs text-muted"><?php echo e($sitesUsed); ?> / <?php echo e($plan['max_sites']); ?></dd>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-surface-2" role="progressbar" aria-label="Website usage" aria-valuemin="0" aria-valuemax="<?php echo e($plan['max_sites']); ?>" aria-valuenow="<?php echo e(min($sitesUsed, $plan['max_sites'])); ?>">
                        <span class="block h-full rounded-full bg-accent transition-[width]" style="width: <?php echo e($plan['max_sites'] > 0 ? min(100, $sitesUsed / $plan['max_sites'] * 100) : 0); ?>%"></span>
                    </div>
                    <p class="mt-1.5 text-xs text-muted"><?php echo e($sitesRemaining); ?> <?php echo e(\Illuminate\Support\Str::plural('website', $sitesRemaining)); ?> remaining</p>
                </div>

                <div>
                    <div class="flex items-baseline justify-between gap-3">
                        <dt class="text-sm font-medium text-text">Scans today</dt>
                        <dd class="font-mono text-xs text-muted"><?php echo e($scansTodayUsed); ?> / <?php echo e($plan['max_scans_per_day']); ?></dd>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-surface-2" role="progressbar" aria-label="Daily scan usage" aria-valuemin="0" aria-valuemax="<?php echo e($plan['max_scans_per_day']); ?>" aria-valuenow="<?php echo e(min($scansTodayUsed, $plan['max_scans_per_day'])); ?>">
                        <span class="block h-full rounded-full bg-accent transition-[width]" style="width: <?php echo e($plan['max_scans_per_day'] > 0 ? min(100, $scansTodayUsed / $plan['max_scans_per_day'] * 100) : 0); ?>%"></span>
                    </div>
                    <p class="mt-1.5 text-xs text-muted"><?php echo e($scansTodayRemaining); ?> <?php echo e(\Illuminate\Support\Str::plural('scan', $scansTodayRemaining)); ?> remaining today</p>
                </div>
            </dl>
        </section>
    </div>

    <section class="mt-4 rounded-2xl border border-bad/20 bg-bad/5 p-5 sm:p-6" aria-labelledby="delete-account-title">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-2xl">
                <h2 id="delete-account-title" class="font-heading text-lg font-semibold text-text">Delete account</h2>
                <p class="mt-1 text-sm leading-6 text-muted">Permanently delete your account, websites, scans, and findings. This cannot be undone.</p>
            </div>
            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'button','variant' => 'danger','wire:click' => 'openDeleteConfirmation','wire:loading.attr' => 'disabled','wire:target' => 'openDeleteConfirmation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'danger','wire:click' => 'openDeleteConfirmation','wire:loading.attr' => 'disabled','wire:target' => 'openDeleteConfirmation']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <span wire:loading.remove wire:target="openDeleteConfirmation">Delete account</span>
                <span wire:loading wire:target="openDeleteConfirmation">Opening confirmation…</span>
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
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($confirmingDelete): ?>
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-black/70 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:click="cancelDelete" role="presentation">
            <section class="w-full max-w-md rounded-t-3xl border border-border-hi bg-surface p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] shadow-2xl sm:rounded-2xl sm:p-6" wire:click.stop role="alertdialog" aria-modal="true" aria-labelledby="confirm-delete-account-title">
                <div class="grid size-11 place-items-center rounded-xl border border-bad/20 bg-bad/10 text-bad" aria-hidden="true">!</div>
                <h2 id="confirm-delete-account-title" class="mt-4 font-heading text-xl font-semibold text-text">Are you sure you want to delete your account?</h2>
                <p class="mt-2 text-sm leading-6 text-muted">Your account and all websites, scans, and findings will be permanently removed. Type <span class="font-mono font-semibold text-text">DELETE</span> to confirm.</p>

                <form wire:submit="deleteAccount" class="mt-5">
                    <label for="account-delete-confirmation" class="text-xs font-medium text-text">Type DELETE to continue</label>
                    <input
                        id="account-delete-confirmation"
                        type="text"
                        autocomplete="off"
                        autocapitalize="characters"
                        wire:model="confirmationText"
                        wire:loading.attr="disabled"
                        wire:target="deleteAccount"
                        aria-describedby="account-delete-error"
                        class="mt-2 min-h-11 w-full rounded-xl border border-border-hi bg-bg px-3 text-sm text-text outline-none transition placeholder:text-muted focus:border-accent focus:ring-2 focus:ring-accent/20"
                        placeholder="DELETE"
                    >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['confirmationText'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p id="account-delete-error" class="mt-2 text-sm text-bad" role="alert"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'button','variant' => 'secondary','wire:click' => 'cancelDelete','wire:loading.attr' => 'disabled','wire:target' => 'deleteAccount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'secondary','wire:click' => 'cancelDelete','wire:loading.attr' => 'disabled','wire:target' => 'deleteAccount']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
Cancel <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'submit','variant' => 'danger','wire:loading.attr' => 'disabled','wire:target' => 'deleteAccount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'danger','wire:loading.attr' => 'disabled','wire:target' => 'deleteAccount']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <span wire:loading.remove wire:target="deleteAccount">Delete my account</span>
                            <span wire:loading wire:target="deleteAccount">Deleting account…</span>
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
                    </div>
                </form>
            </section>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</section>
