<?php

namespace Database\Seeders;

use App\Models\Tenants\User;
use App\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $email = 'admin@admin.com';
        $password = bcrypt('password');
        if (Schema::hasTable('tenant')) {
            $dbName = DB::connection()->getDatabaseName();
            $tenant = Tenant::find(Str::after($dbName, 'vendora_')) ?? tenant();
            if ($tenant && $tenant->user) {
                $email = $tenant->user->email;
                $password = $tenant->user->password;
            }
        }
        
        $adminUser = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrateur',
                'password' => $password,
                'is_owner' => true,  // Le propriétaire/administrateur du magasin
            ]
        );
        
        // Use professional avatar URLs with clear distinction
        $adminUser->profile()->updateOrCreate(
            ['user_id' => $adminUser->id],
            [
                'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Admin&backgroundColor=b6e3f4'
            ]
        );

        $cashierUser = User::updateOrCreate(
            ['email' => 'cashier@admin.com'],
            [
                'name' => 'Caissier',
                'password' => bcrypt('password'),
                'is_owner' => false,  // Simple employé, pas propriétaire
            ]
        );

        $cashierUser->profile()->updateOrCreate(
            ['user_id' => $cashierUser->id],
            [
                'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Cashier&backgroundColor=c0aede'
            ]
        );
        
        // Wait, roles are assigned in PermissionSeeder. We should let PermissionSeeder do it or assign it here.
        // PermissionSeeder assigns admin role to the first user. So Cashier won't get it.
        // We will assign cashier role if it exists.
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Cashier', 'guard_name' => 'web']);
            $cashierUser->assignRole($role);
        }
    }
}
