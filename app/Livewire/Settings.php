<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\PlanLimits;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Settings extends Component
{
    public bool $confirmingDelete = false;

    public string $confirmationText = '';

    public function openDeleteConfirmation(): void
    {
        $this->resetValidation();
        $this->confirmationText = '';
        $this->confirmingDelete = true;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDelete = false;
        $this->confirmationText = '';
        $this->resetValidation();
    }

    public function deleteAccount()
    {
        $this->validate([
            'confirmationText' => ['required', 'in:DELETE'],
        ], [
            'confirmationText.in' => 'Type DELETE exactly to confirm account deletion.',
        ]);

        $user = $this->user();
        Gate::authorize('delete', $user);
        $user->delete();
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('home');
    }

    public function render()
    {
        $user = $this->user();
        $limits = app(PlanLimits::class);
        $sitesUsed = $user->websites()->count();
        $scansTodayUsed = $limits->scansToday($user);

        return view('livewire.settings', [
            'user' => $user,
            'plan' => [
                'name' => 'Free',
                'max_sites' => $limits->siteLimit(),
                'max_scans_per_day' => $limits->dailyScanLimit(),
            ],
            'sitesUsed' => $sitesUsed,
            'sitesRemaining' => $limits->sitesRemaining($user),
            'scansTodayUsed' => $scansTodayUsed,
            'scansTodayRemaining' => $limits->scansRemaining($user),
        ])->layout('layouts.app', ['title' => 'Settings']);
    }

    private function user(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
