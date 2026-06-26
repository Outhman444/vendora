<?php

namespace App\Livewire\Pages;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('livewire.components.layouts.guest')]
class LandingPage extends Component
{
    public string $selectedLocale = 'fr';

    public function mount(): void
    {
        // Set current locale from session or default to French
        $this->selectedLocale = session()->get('locale', app()->getLocale());
        
        // Check if user is logged in as admin or tenant user
        if (session()->has('super_admin_id') || (auth()->guard('web')->check())) {
            // Redirect to appropriate dashboard
            if (session()->has('super_admin_id')) {
                redirect()->to('/member');
            } else {
                redirect()->to('/member');
            }
        }
    }

    public function updatedSelectedLocale($value): void
    {
        session()->put('locale', $value);
        app()->setLocale($value);
    }

    public function changeLocale(): void
    {
        session()->put('locale', $this->selectedLocale);
        app()->setLocale($this->selectedLocale);
    }

    public function render()
    {
        return view('livewire.pages.landing-page');
    }
}
