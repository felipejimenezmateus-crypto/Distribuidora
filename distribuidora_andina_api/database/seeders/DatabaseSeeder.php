<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'vendedor@andina.com'],
            ['name' => 'Vendedor Andina', 'password' => Hash::make('password')]
        );

        User::firstOrCreate(
            ['email' => 'admin@andina.com'],
            ['name' => 'Admin Andina', 'password' => Hash::make('password')]
        );

        Producto::insertOrIgnore([
            ['nombre' => 'Detergente Líquido 3L', 'sku' => 'ASE-001', 'precio_cop' => 28500, 'stock' => 45, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Cloro Desinfectante 2L', 'sku' => 'ASE-002', 'precio_cop' => 9200, 'stock' => 80, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Café Molido Tradicional 500g', 'sku' => 'CAF-001', 'precio_cop' => 18900, 'stock' => 60, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Azúcar Morena 1kg', 'sku' => 'CAF-002', 'precio_cop' => 5400, 'stock' => 100, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Vasos Desechables Cafetería x50', 'sku' => 'CAF-003', 'precio_cop' => 7800, 'stock' => 120, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Cliente::firstOrCreate(
            ['nit_o_cedula' => '900123456-1'],
            ['nombre' => 'Tienda El Vecino', 'telefono' => '3105550101', 'departamento' => 'Cundinamarca', 'ciudad' => 'Chía', 'direccion' => 'Cra 9 # 12-45']
        );
    }
}
