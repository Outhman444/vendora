<?php

namespace App\Filament\Tenant\Pages;

use App\Models\Admin;
use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\LoginResponse;
use Filament\Pages\Auth\Login;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TenantLogin extends Login
{
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // Allow Super Admin (from central `admins` table) to log in
        $admin = Admin::where('email', $email)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            session([
                'super_admin_id'    => $admin->id,
                'super_admin_email' => $admin->email,
                'super_admin_name'  => $admin->name,
            ]);
            return app(LoginResponse::class);
        }

        // Normal tenant user login
        $loginResponse = parent::authenticate();

        /** @var \App\Models\Tenants\User $user */
        $user = Filament::auth()->user();

        if ($user && !$user->can('access web app')) {
            throw ValidationException::withMessages([
                'data.email' => 'You do not have permission to access the web app',
            ]);
        }

        if ($user) {
            $user->profile()->updateOrCreate(
                ['user_id' => $user->getKey()],
                ['timezone' => 'Asia/Jakarta']
            );
        }

        return $loginResponse;
    }

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }
    }
}
