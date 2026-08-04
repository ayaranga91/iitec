<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect([
            'gestionar productos',
            'gestionar categorias',
            'gestionar etiquetas',
            'gestionar atributos',
            'gestionar marcas',
            'gestionar inventario',
            'gestionar pedidos',
            'gestionar pagos',
            'gestionar clientes',
            'gestionar seo',
            'gestionar blog',
            'gestionar banners',
            'gestionar configuracion',
            'ver reportes',
        ])->map(fn ($name) => Permission::findOrCreate($name, 'web'));

        $allPermissions = $permissions->pluck('name')->all();

        Role::findOrCreate('super_admin', 'web')->syncPermissions($allPermissions);
        Role::findOrCreate('admin', 'web')->syncPermissions($allPermissions);
        Role::findOrCreate('almacen', 'web')->syncPermissions([
            'gestionar inventario',
            'ver reportes',
        ]);
        Role::findOrCreate('ventas', 'web')->syncPermissions([
            'gestionar pedidos',
            'gestionar pagos',
            'gestionar clientes',
            'ver reportes',
        ]);
        Role::findOrCreate('marketing', 'web')->syncPermissions([
            'gestionar etiquetas',
            'gestionar seo',
            'gestionar blog',
            'gestionar banners',
            'ver reportes',
        ]);

        $admin = User::query()->firstWhere('email', 'admin@iitec.test');

        if ($admin) {
            $admin->forceFill(['is_admin' => true])->save();
            $admin->syncRoles(['super_admin']);
        }
    }
}
