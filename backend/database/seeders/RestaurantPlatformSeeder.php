<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RestaurantPlatformSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $roles = Role::query()->get()->keyBy('name');

        $users = [
            ['name' => 'Admin Restaurant', 'email' => 'admin@restaurant.test', 'role' => Role::ADMIN],
            ['name' => 'Caisse Frontdesk', 'email' => 'cashier@restaurant.test', 'role' => Role::CASHIER],
            ['name' => 'Serveur Salle', 'email' => 'waiter@restaurant.test', 'role' => Role::WAITER],
            ['name' => 'Chef Cuisine', 'email' => 'kitchen@restaurant.test', 'role' => Role::KITCHEN],
            ['name' => 'Gestion Stock', 'email' => 'stock@restaurant.test', 'role' => Role::STOCK_MANAGER],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'phone' => '+212600000000',
                    'role_id' => $roles[$user['role']]->id,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );
        }

        foreach ([2, 2, 4, 4, 6, 6, 8, 10] as $index => $capacity) {
            RestaurantTable::query()->updateOrCreate(
                ['number' => 'T'.($index + 1)],
                [
                    'capacity' => $capacity,
                    'status' => RestaurantTable::STATUS_FREE,
                    'location' => $index < 4 ? 'Salle principale' : 'Terrasse',
                ]
            );
        }

        $categories = [
            'Entrees' => 'Plats d ouverture et assiettes a partager.',
            'Plats' => 'Plats principaux servis en salle.',
            'Desserts' => 'Selection sucree.',
            'Boissons' => 'Boissons froides et chaudes.',
        ];

        foreach ($categories as $name => $description) {
            Category::query()->updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $ingredients = [
            ['name' => 'Pates', 'unit' => 'g', 'current_quantity' => 10000, 'minimum_quantity' => 2000],
            ['name' => 'Sauce tomate', 'unit' => 'g', 'current_quantity' => 6000, 'minimum_quantity' => 1200],
            ['name' => 'Parmesan', 'unit' => 'g', 'current_quantity' => 2500, 'minimum_quantity' => 500],
            ['name' => 'Laitue', 'unit' => 'g', 'current_quantity' => 3000, 'minimum_quantity' => 600],
            ['name' => 'Poulet', 'unit' => 'g', 'current_quantity' => 7000, 'minimum_quantity' => 1500],
            ['name' => 'Chocolat', 'unit' => 'g', 'current_quantity' => 4000, 'minimum_quantity' => 900],
            ['name' => 'Cafe', 'unit' => 'g', 'current_quantity' => 1500, 'minimum_quantity' => 300],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::query()->updateOrCreate(['name' => $ingredient['name']], $ingredient + ['is_active' => true]);
        }

        $menuItems = [
            [
                'category' => 'Plats',
                'name' => 'Pasta Signature',
                'description' => 'Pates maison, sauce tomate et parmesan.',
                'price' => 14.50,
                'ingredients' => ['Pates' => 180, 'Sauce tomate' => 120, 'Parmesan' => 20],
            ],
            [
                'category' => 'Entrees',
                'name' => 'Salade du Jardin',
                'description' => 'Laitue, herbes et vinaigrette maison.',
                'price' => 8.50,
                'ingredients' => ['Laitue' => 120],
            ],
            [
                'category' => 'Desserts',
                'name' => 'Tarte Chocolat',
                'description' => 'Ganache intense au chocolat.',
                'price' => 7.90,
                'ingredients' => ['Chocolat' => 90],
            ],
            [
                'category' => 'Boissons',
                'name' => 'Cafe Maison',
                'description' => 'Cafe filtre de la maison.',
                'price' => 2.80,
                'ingredients' => ['Cafe' => 12],
            ],
        ];

        foreach ($menuItems as $item) {
            $category = Category::query()->where('name', $item['category'])->firstOrFail();
            $menuItem = MenuItem::query()->updateOrCreate(
                ['category_id' => $category->id, 'name' => $item['name']],
                [
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'is_available' => true,
                ]
            );

            $sync = [];

            foreach ($item['ingredients'] as $ingredientName => $quantity) {
                $ingredient = Ingredient::query()->where('name', $ingredientName)->firstOrFail();
                $sync[$ingredient->id] = ['quantity' => $quantity];
            }

            $menuItem->ingredients()->sync($sync);
        }
    }
}
