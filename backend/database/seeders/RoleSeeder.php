<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => Role::ADMIN,
                'label' => 'Administrateur',
                'permissions' => [
                    'dashboard.view',
                    'users.manage',
                    'roles.view',
                    'tables.manage',
                    'reservations.manage',
                    'menu.manage',
                    'orders.manage',
                    'kitchen.manage',
                    'payments.manage',
                    'stock.manage',
                ],
            ],
            [
                'name' => Role::CASHIER,
                'label' => 'Receptionniste / Caissier',
                'permissions' => [
                    'dashboard.view',
                    'tables.view',
                    'reservations.manage',
                    'orders.manage',
                    'payments.manage',
                ],
            ],
            [
                'name' => Role::WAITER,
                'label' => 'Serveur',
                'permissions' => [
                    'dashboard.view',
                    'tables.view',
                    'reservations.view',
                    'menu.view',
                    'orders.manage',
                ],
            ],
            [
                'name' => Role::KITCHEN,
                'label' => 'Personnel de cuisine',
                'permissions' => [
                    'dashboard.view',
                    'kitchen.manage',
                    'menu.view',
                    'orders.view',
                ],
            ],
            [
                'name' => Role::STOCK_MANAGER,
                'label' => 'Responsable du stock',
                'permissions' => [
                    'dashboard.view',
                    'stock.manage',
                    'menu.view',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(['name' => $role['name']], $role);
        }
    }
}
