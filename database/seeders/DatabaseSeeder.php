<?php

namespace Database\Seeders;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Role::create(['name' => 'SUPER ADMIN']);
        Role::create(['name' => 'ADMINISTRADOR']);
        Role::create(['name' => 'VENDEDOR']);
        Role::create(['name' => 'CLIENTE']);
        Role::create(['name' => 'GERENTE']);
        Role::create(['name' => 'CONTADOR']);
        Role::create(['name' => 'INVITADO']);

        User::create([
          'name'     => 'Super Admin',
          'email'    => 'josetrujillot12@gmail.com',
          'password' => bcrypt('12345678')
        ])->assignRole('SUPER ADMIN');

        Ajuste::create([
          'nombre'       => 'First Ecommerce',
          'descripcion'  => 'Tienda virtual de productos variados',
          'sucursal'     => 'Sucursal Principal',
          'direccion'    => 'Dirección de la empresa',
          'telefonos'    => '123-456-7890',
          'email'        => 'josetrujillot12@gmail.com',
          'logo'         => 'logos/4VwP0wt8Qdibbzzz3ZhZpghHX0RowAdbWunBt0jw.png',
          'imagen_login' => 'imagenes_login/JrTmo1q1hOdeEnC6uX0aFODkmSpCwvKa6tZeEPfp.png',
          'divisa'       => 'CO$',
          'pagina_web'   => 'https://example.com'
        ]);

        Categoria::factory(15)->create();
        Product::factory(40)->create();
    }
}
