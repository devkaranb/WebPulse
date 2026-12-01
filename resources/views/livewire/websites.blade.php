<div wire:poll.15s>
    <section class="py-4 sm:py-8" aria-labelledby="websites-title">
        <p class="font-mono text-xs font-medium uppercase tracking-[0.16em] text-accent-2">Workspace</p>
        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 id="websites-title" class="font-heading text-3xl font-semibold tracking-[-0.04em] text-text">Websites</h1>
                <p class="mt-2 text-sm leading-6 text-muted">Choose a website to review its scans and reports.</p>
            </div>
            <x-button
                type="button"
                wire:click="openAddWebsiteModal"
                wire:loading.attr="disabled"
                wire:target="openAddWebsiteModal"
            >
                <span aria-hidden="true">+</span>
                Add website
            </x-button>
        </div>

        @if (session()->has('status'))
            <div class="mt-5 rounded-xl border border-good/20 bg-good/5 px-4 py-3 text-sm text-good" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($scanError)
            <div class="mt-5 flex items-start justify-between gap-3 rounded-xl border border-ok/20 bg-ok/5 px-4 py-3 text-sm text-ok" role="alert">
                <p>{{ $scanError }}</p>
                <button type="button" wire:click="$set('scanError', null)" class="grid size-8 shrink-0 place-items-center rounded-lg hover:bg-ok/10" aria-label="Dismiss message">×</button>
            </div>
        @endif

        @if ($createdWebsiteCard)
            <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-good/20 bg-good/5 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-text">{{ $createdWebsiteCard['website']->name }} was added</p>
                    <p class="mt-1 text-sm text-muted">Open its scan history or start the first scan.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-button :href="route('sites.show', $createdWebsiteCard['website'])" variant="secondary">View website</x-button>
                    @if ($createdWebsiteCard['can_scan'])
                        <x-button
                            type="button"
                            wire:click="scanNow({{ $createdWebsiteCard['website']->id }})"
                            wire:loading.attr="disabled"
                            wire:target="scanNow"
                        >Scan now</x-button>
                    @else
                        <span class="self-center text-xs text-muted">{{ $createdWebsiteCard['scan_reason'] }}</span>
                    @endif
                </div>
            </div>
        @endif

        <div class="mt-7 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-heading text-xl font-semibold text-text">Your websites</h2>
                <p class="mt-1 text-sm text-muted">{{ $websites->count() }} of {{ $siteLimit }} website slots used</p>
            </div>
            <p class="font-mono text-xs text-muted">{{ $scansTodayUsed }} / {{ $scansTodayLimit }} scans used today</p>
        </div>

        @if ($websites->isEmpty())
            <div class="wp-card mt-5">
                <x-empty-state
                    title="No websites yet"
                    description="Add a public website to start scans and keep its reports together in one place."
                >
                    <x-button type="button" wire:click="openAddWebsiteModal">Add your first website</x-button>
                </x-empty-state>
            </div>
        @else
            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($websites as $website)
                    @php
                        $latestScan = $website->scans->first();
                    @endphp
                    <article wire:key="website-{{ $website->id }}" class="wp-card flex min-w-0 flex-col p-4 sm:p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="truncate text-base font-semibold text-text">
                                    <a href="{{ route('sites.show', $website) }}" class="rounded-sm hover:text-accent-2 focus-visible:outline-2 focus-visible:outline-accent">
                                        {{ $website->name }}
                                    </a>
                                </h3>
                                <p class="mt-1 truncate text-sm text-muted">{{ $website->host }}</p>
                            </div>
                            <span class="shrink-0 rounded-full border border-border px-2.5 py-1 font-mono text-xs text-muted">
                                {{ $website->scans_count }} {{ \Illuminate\Support\Str::plural('scan', $website->scans_count) }}
                            </span>
                        </div>

                        <div class="mt-4 flex min-h-8 flex-wrap items-center gap-2">
                            @if ($latestScan)
                                <x-status-chip :status="$latestScan->status" />
                                @if ($latestScan->overall_score !== null)
                                    <x-grade-chip :score="$latestScan->overall_score" />
                                @endif
                            @else
                                <span class="rounded-full border border-dashed border-border-hi px-2.5 py-1 text-xs text-muted">No scans yet</span>
                            @endif
                        </div>

                        @if ($latestScan)
                            <p class="mt-3 text-xs text-muted">
                                Latest scan · {{ $latestScan->created_at->format('M j, Y · g:i A') }}
                            </p>
                        @else
                            <p class="mt-3 text-xs text-muted">Add a scan to create the first report for this website.</p>
                        @endif

                        <div class="mt-5 flex flex-wrap gap-2 border-t border-border pt-4">
                            <x-button :href="route('sites.show', $website)" variant="secondary">Website &amp; scan history</x-button>
                            @if ($latestScan)
                                <x-button :href="route('scans.show', $latestScan)">Latest report</x-button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @if ($showAddWebsiteModal)
        <div
            class="fixed inset-0 z-50 flex items-end justify-center bg-black/70 p-0 backdrop-blur-sm sm:items-center sm:p-4"
            wire:click="closeAddWebsiteModal"
            wire:keydown.escape.window="closeAddWebsiteModal"
            role="presentation"
        >
            <section
                class="max-h-[90svh] w-full max-w-lg overflow-y-auto rounded-t-3xl border border-border-hi bg-surface pb-[calc(1.25rem+env(safe-area-inset-bottom))] shadow-2xl sm:rounded-2xl sm:pb-5"
                wire:click.stop
                role="dialog"
                aria-modal="true"
                aria-labelledby="add-website-title"
                aria-describedby="add-website-description"
            >
                <div class="flex items-start justify-between gap-4 px-5 pb-4 pt-5 sm:px-6 sm:pt-6">
                    <div>
                        <p class="font-mono text-[10px] font-medium uppercase tracking-[0.16em] text-accent-2">New website</p>
                        <h2 id="add-website-title" class="mt-2 font-heading text-xl font-semibold text-text">Add a website</h2>
                        <p id="add-website-description" class="mt-1 text-sm leading-6 text-muted">Add a public website to your scan history.</p>
                    </div>
                    <button type="button" wire:click="closeAddWebsiteModal" class="grid size-11 shrink-0 place-items-center rounded-xl text-muted hover:bg-surface-2" aria-label="Close dialog">×</button>
                </div>

                <form wire:submit="addWebsite" class="space-y-4 px-5 sm:px-6">
                    <div>
                        <label for="websites-url" class="mb-2 block text-sm font-medium text-text">Website URL</label>
                        <input
                            id="websites-url"
                            type="text"
                            inputmode="url"
                            autocomplete="url"
                            placeholder="example.com"
                            wire:model="urlInput"
                            aria-describedby="websites-url-help"
                            class="min-h-12 w-full rounded-xl border border-border-hi bg-bg px-4 text-base text-text placeholder:text-muted/70 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20"
                        >
                        <p id="websites-url-help" class="mt-2 break-all text-xs leading-5 text-muted">
                            @if ($urlPreview)
                                We’ll scan <span class="font-mono text-text">{{ $urlPreview }}</span>
                            @else
                                Enter a hostname; HTTPS is used by default.
                            @endif
                        </p>
                        @error('urlInput') <p class="mt-2 text-sm text-bad" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="websites-name" class="mb-2 block text-sm font-medium text-text">Name <span class="font-normal text-muted">Optional</span></label>
                        <input
                            id="websites-name"
                            type="text"
                            maxlength="80"
                            placeholder="My website"
                            wire:model="nameInput"
                            class="min-h-12 w-full rounded-xl border border-border-hi bg-bg px-4 text-base text-text placeholder:text-muted/70 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20"
                        >
                        @error('nameInput') <p class="mt-2 text-sm text-bad" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <p class="rounded-xl border border-border bg-surface-2/70 px-3 py-2.5 text-xs leading-5 text-muted">
                        {{ $sitesRemaining }} of {{ $siteLimit }} website slots available.
                    </p>

                    <div class="flex flex-col-reverse gap-2 pt-1 sm:flex-row sm:justify-end">
                        <x-button type="button" variant="secondary" wire:click="closeAddWebsiteModal" wire:loading.attr="disabled" wire:target="addWebsite">Cancel</x-button>
                        <x-button type="submit" wire:loading.attr="disabled" wire:target="addWebsite">
                            <span wire:loading.remove wire:target="addWebsite">Add website</span>
                            <span wire:loading wire:target="addWebsite">Adding…</span>
                        </x-button>
                    </div>
                </form>
            </section>
        </div>
    @endif
</div>
