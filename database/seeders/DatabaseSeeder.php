<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Inventory;
use App\Models\Reservation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        $admin = User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@restauranager.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'active'   => true,
        ]);

        // Crear usuario básico
        User::create([
            'name'     => 'Mesero Demo',
            'email'    => 'mesero@restauranager.com',
            'password' => Hash::make('mesero123'),
            'role'     => 'user',
            'active'   => true,
        ]);

        // Inventario de ejemplo
        $inventoryItems = [
            ['name' => 'Arroz',          'category' => 'granos',    'quantity' => 50,  'unit' => 'kg',       'price' => 3500,   'min_stock' => 10],
            ['name' => 'Pollo',          'category' => 'carnes',    'quantity' => 30,  'unit' => 'kg',       'price' => 12000,  'min_stock' => 5],
            ['name' => 'Carne de res',   'category' => 'carnes',    'quantity' => 20,  'unit' => 'kg',       'price' => 28000,  'min_stock' => 5],
            ['name' => 'Papas',          'category' => 'verduras',  'quantity' => 40,  'unit' => 'kg',       'price' => 2500,   'min_stock' => 8],
            ['name' => 'Tomates',        'category' => 'verduras',  'quantity' => 15,  'unit' => 'kg',       'price' => 4000,   'min_stock' => 3],
            ['name' => 'Aceite vegetal', 'category' => 'aceites',   'quantity' => 12,  'unit' => 'litros',   'price' => 8500,   'min_stock' => 2],
            ['name' => 'Sal',            'category' => 'condimentos','quantity' => 5,  'unit' => 'kg',       'price' => 1500,   'min_stock' => 1],
            ['name' => 'Gaseosa Cola',   'category' => 'bebidas',   'quantity' => 60,  'unit' => 'unidades', 'price' => 3500,   'min_stock' => 12],
            ['name' => 'Agua mineral',   'category' => 'bebidas',   'quantity' => 48,  'unit' => 'unidades', 'price' => 2000,   'min_stock' => 10],
            ['name' => 'Harina de trigo','category' => 'granos',    'quantity' => 25,  'unit' => 'kg',       'price' => 4000,   'min_stock' => 5],
            ['name' => 'Huevos',         'category' => 'lácteos',   'quantity' => 120, 'unit' => 'unidades', 'price' => 600,    'min_stock' => 24],
            ['name' => 'Leche',          'category' => 'lácteos',   'quantity' => 20,  'unit' => 'litros',   'price' => 3200,   'min_stock' => 5],
            ['name' => 'Queso',          'category' => 'lácteos',   'quantity' => 8,   'unit' => 'kg',       'price' => 18000,  'min_stock' => 2],
            ['name' => 'Lechuga',        'category' => 'verduras',  'quantity' => 10,  'unit' => 'unidades', 'price' => 3000,   'min_stock' => 3],
            ['name' => 'Servilletas',    'category' => 'insumos',   'quantity' => 500, 'unit' => 'unidades', 'price' => 50,     'min_stock' => 100],
        ];

        foreach ($inventoryItems as $item) {
            Inventory::create(array_merge($item, ['created_by' => $admin->id]));
        }

        // Reservas de ejemplo
        $reservations = [
            [
                'client_name'      => 'Carlos Mendoza',
                'client_phone'     => '310 555 1234',
                'client_email'     => 'carlos@email.com',
                'reservation_date' => now()->addDays(1)->setTime(13, 0),
                'people_count'     => 4,
                'table_number'     => '5',
                'status'           => 'confirmed',
                'notes'            => 'Cumpleaños, decorar mesa',
            ],
            [
                'client_name'      => 'María García',
                'client_phone'     => '315 777 8899',
                'client_email'     => 'maria@email.com',
                'reservation_date' => now()->addDays(2)->setTime(20, 30),
                'people_count'     => 2,
                'table_number'     => '3',
                'status'           => 'pending',
                'notes'            => 'Aniversario',
            ],
            [
                'client_name'      => 'Empresa XYZ',
                'client_phone'     => '601 234 5678',
                'client_email'     => 'eventos@xyz.com',
                'reservation_date' => now()->addDays(5)->setTime(12, 0),
                'people_count'     => 12,
                'table_number'     => 'Salón',
                'status'           => 'confirmed',
                'notes'            => 'Almuerzo corporativo - menú ejecutivo',
            ],
            [
                'client_name'      => 'Juan Pérez',
                'client_phone'     => '320 111 2233',
                'client_email'     => null,
                'reservation_date' => now()->addDays(3)->setTime(19, 0),
                'people_count'     => 6,
                'table_number'     => '8',
                'status'           => 'pending',
                'notes'            => null,
            ],
            [
                'client_name'      => 'Ana López',
                'client_phone'     => '318 444 5566',
                'client_email'     => 'ana@email.com',
                'reservation_date' => now()->subDays(1)->setTime(13, 30),
                'people_count'     => 3,
                'table_number'     => '2',
                'status'           => 'completed',
                'notes'            => null,
            ],
        ];

        foreach ($reservations as $res) {
            Reservation::create(array_merge($res, ['created_by' => $admin->id]));
        }
    }
}
