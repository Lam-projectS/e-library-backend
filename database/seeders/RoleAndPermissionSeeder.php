<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        collect([
            'manage books',
            'manage borrowings',
            'manage returns',
            'manage users',
            'manage categories',
            'self-borrow',
        ])->each(fn ($name) => Permission::findOrCreate($name));

        $superAdmin = Role::findOrCreate('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::findOrCreate('admin');
        $admin->givePermissionTo(['manage books', 'manage borrowings', 'manage returns', 'manage users', 'manage categories']);

        $pustakawan = Role::findOrCreate('pustakawan');
        $pustakawan->givePermissionTo(['manage books', 'manage borrowings', 'manage returns', 'manage categories']);

        collect([
            ['nama' => 'Pemrograman', 'deskripsi' => 'Buku tentang pemrograman dan pengembangan perangkat lunak'],
            ['nama' => 'Jaringan Komputer', 'deskripsi' => 'Buku tentang jaringan dan infrastruktur IT'],
            ['nama' => 'Basis Data', 'deskripsi' => 'Buku tentang database dan manajemen data'],
            ['nama' => 'Desain Grafis', 'deskripsi' => 'Buku tentang desain dan multimedia'],
            ['nama' => 'Matematika', 'deskripsi' => 'Buku tentang ilmu matematika dan statistik'],
            ['nama' => 'Agama', 'deskripsi' => 'Buku tentang ilmu agama dan keislaman'],
            ['nama' => 'Bahasa', 'deskripsi' => 'Buku tentang bahasa dan sastra'],
            ['nama' => 'Sejarah', 'deskripsi' => 'Buku tentang sejarah dan kebudayaan'],
        ])->each(fn ($item) => Category::create([
            'nama' => $item['nama'],
            'slug' => Str::slug($item['nama']),
            'deskripsi' => $item['deskripsi'],
        ]));

        collect([
            ['name' => 'Super Admin', 'email' => 'superadmin@library.test', 'role' => 'super_admin'],
            ['name' => 'Admin', 'email' => 'admin@library.test', 'role' => 'admin'],
            ['name' => 'Pustakawan Santri', 'email' => 'pustakawan.santri@library.test', 'role' => 'pustakawan', 'type' => 'santri'],
            ['name' => 'Pustakawan Staff', 'email' => 'pustakawan.staff@library.test', 'role' => 'pustakawan', 'type' => 'staff'],
            ['name' => 'Santri User', 'email' => 'santri@library.test', 'role' => null, 'type' => 'santri'],
            ['name' => 'Staff User', 'email' => 'staff@library.test', 'role' => null, 'type' => 'staff'],
        ])->each(function ($item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => bcrypt('password'),
                'pustakawan_type' => $item['type'] ?? null,
            ]);

            if ($item['role']) {
                $user->assignRole($item['role']);
            }
        });
    }
}
