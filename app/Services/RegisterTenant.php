<?php

namespace App\Services;

use App\Constants\Role;
use App\Models\Tenants\About;
use App\Models\Tenants\User;
use App\Notifications\DomainCreated;
use App\Tenant;
use Illuminate\Support\Facades\Artisan;

class RegisterTenant
{
    public function create(array $data): Tenant
    {
        $name = $data['name'] ?? null;
        
        \Log::info('Starting tenant creation for: ' . $name);
        
        /** @var Tenant */
        $tenant = Tenant::create([
            'id' => $name,
            'tenancy_db_name' => 'vendora_'.$name,
            'tenancy_email' => $data['email'],
        ]);

        \Log::info('Tenant created with ID: ' . $tenant->id);

        $tenant->domains()->create([
            'domain' => $data['domain'],
        ]);

        \Log::info('Domain created: ' . $data['domain']);

        $tenant->run(function () use ($data, $tenant) {
            try {
                \Log::info('Starting tenant context execution for: ' . $tenant->id);
                
                $user = User::create([
                    'name' => $data['full_name'] ?? $data['email'],
                    'email' => $data['email'],
                    'password' => bcrypt($data['password']),
                    'is_owner' => true,
                ]);

                \Log::info('User created with ID: ' . $user->id . ' and email: ' . $user->email);

                About::create([
                    'shop_name' => $data['full_name'] ?? null,
                    'business_type' => $data['business_type'],
                    'other_business_type' => $data['other_business_type'] ?? null,
                ]);

                \Log::info('About record created');

                // Skip notification to avoid mailpit connection issues
                // $user->notify(new DomainCreated());

                Artisan::call('db:seed', [
                    '--class' => 'PermissionSeeder',
                ]);
                \Log::info('PermissionSeeder completed');

                Artisan::call('db:seed', [
                    '--class' => 'PaymentMethodSeeder',
                ]);
                \Log::info('PaymentMethodSeeder completed');

                Artisan::call('db:seed', [
                    '--class' => 'CategorySeeder',
                ]);
                \Log::info('CategorySeeder completed');

                $user->assignRole(Role::admin);
                \Log::info('Admin role assigned to user: ' . $user->id);
            } catch (\Exception $e) {
                \Log::error('Error creating tenant user: ' . $e->getMessage());
                \Log::error('Error trace: ' . $e->getTraceAsString());
                throw $e;
            }
        });

        \Log::info('Tenant creation completed successfully for: ' . $tenant->id);

        return $tenant;
    }
}
