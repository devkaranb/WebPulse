<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\PlanLimits;

class Websites extends Dashboard
{
    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 401);

        $websites = $user->websites()
            ->withCount('scans')
            ->with([
                'scans' => fn ($query) => $query->latest()->limit(1),
            ])
            ->latest()
            ->get();
        $limits = app(PlanLimits::class);
        $createdWebsite = $this->createdWebsiteId
            ? $user->websites()->find($this->createdWebsiteId)
            : null;
        $createdWebsiteCard = null;

        if ($createdWebsite) {
            $reason = $limits->scanBlockReason($user, $createdWebsite);
            $createdWebsiteCard = [
                'website' => $createdWebsite,
                'can_scan' => $reason === null,
                'scan_reason' => $reason,
            ];
        }

        return view('livewire.websites', [
            'websites' => $websites,
            'createdWebsiteCard' => $createdWebsiteCard,
            'siteLimit' => $limits->siteLimit(),
            'sitesRemaining' => $limits->sitesRemaining($user),
            'scansTodayUsed' => $limits->scansToday($user),
            'scansTodayLimit' => $limits->dailyScanLimit(),
        ])->layout('layouts.app', ['title' => 'Websites']);
    }
}
