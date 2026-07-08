<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Define permissions list
        $permissions = [
            // users
            'user.create', 'user.update', 'user.delete', 'user.view',
            // roles
            'role.create', 'role.update', 'role.delete', 'role.view',
            // units
            'unit.create', 'unit.update', 'unit.delete', 'unit.view',
            // categories
            'category.create', 'category.update', 'category.delete', 'category.view',
            // ordners
            'ordner.create', 'ordner.update', 'ordner.delete', 'ordner.view',
            // boxes
            'box.create', 'box.update', 'box.delete', 'box.view',
            // racks
            'rack.create', 'rack.update', 'rack.delete', 'rack.view',
            // incoming letters
            'incoming.create', 'incoming.update', 'incoming.delete', 'incoming.view',
            // outgoing letters
            'outgoing.create', 'outgoing.update', 'outgoing.delete', 'outgoing.view',
            // korins
            'korin.create', 'korin.update', 'korin.delete', 'korin.view',
            // archives
            'archive.create', 'archive.update', 'archive.delete', 'archive.view',
            // pengirims
            'pengirim.create', 'pengirim.update', 'pengirim.delete', 'pengirim.view',
            // document types
            'document_type.create', 'document_type.update', 'document_type.delete', 'document_type.view',
            // loans
            'loan.create', 'loan.update', 'loan.delete', 'loan.view',
            // retentions
            'retention.create', 'retention.update', 'retention.delete', 'retention.view',
            // audit logs
            'audit.view',
            // system setting view & administration
            'setting.view',
        ];
 
        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign created permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $boardRole = Role::firstOrCreate(['name' => 'Board']);
        $staffRole = Role::firstOrCreate(['name' => 'Staff']);
        $kepalaUnitRole = Role::firstOrCreate(['name' => 'Kepala Unit']);

        // Kepala Unit gets approval, view and CRUD permissions (excluding user/unit configurations and settings admin)
        $kepalaUnitRole->syncPermissions([
            'category.view',
            'incoming.create', 'incoming.update', 'incoming.view',
            'outgoing.create', 'outgoing.update', 'outgoing.view',
            'korin.create', 'korin.update', 'korin.view',
            'archive.create', 'archive.update', 'archive.view',
        ]);

        // Super Admin gets all permissions
        $superAdminRole->syncPermissions(Permission::all());

        // Admin gets general view and write permissions (excluding user & unit management, settings administration)
        $adminRole->syncPermissions([
            'category.create', 'category.update', 'category.view',
            'incoming.create', 'incoming.update', 'incoming.view',
            'outgoing.create', 'outgoing.update', 'outgoing.view',
            'korin.create', 'korin.update', 'korin.view',
            'archive.create', 'archive.view',
        ]);

        // Board gets viewing and setting/approval permissions (including settings)
        $boardRole->syncPermissions([
            'setting.view',
            'user.view', 'unit.view', 'category.view',
            'incoming.view', 'outgoing.view', 'korin.view', 'archive.view',
        ]);

        // Staff gets minimal view and create/draft (no delete/settings permissions)
        $staffRole->syncPermissions([
            'incoming.view',
            'outgoing.view',
            'korin.create', 'korin.view',
            'archive.create', 'archive.view',
        ]);

        // Create default working units if none exist
        $defaultUnit = Unit::firstOrCreate(
            ['code' => 'IT'],
            [
                'name' => 'Information Technology Division',
                'short_name' => 'IT',
                'color' => '#4f46e5',
                'description' => 'System administrators and support.',
            ]
        );

        Unit::firstOrCreate(
            ['code' => 'HRD'],
            [
                'name' => 'Human Resources Department',
                'short_name' => 'HR',
                'color' => '#0284c7',
                'description' => 'Personnel management.',
            ]
        );

        // Create Super Admin Account
        $superadminUser = User::updateOrCreate(
            ['email' => 'superadmin@kkusb.co.id'],
            [
                'name' => 'Super Administrator',
                'nik' => '99999999',
                'password' => Hash::make('superadmin123'),
                'unit_id' => $defaultUnit->id,
            ]
        );

        $superadminUser->assignRole('Super Admin');

        // Create Staff User for testing
        $staffUser = User::updateOrCreate(
            ['email' => 'staff@kkusb.co.id'],
            [
                'name' => 'John Staff',
                'nik' => '10000001',
                'password' => Hash::make('staff123'),
                'unit_id' => $defaultUnit->id,
            ]
        );

        $staffUser->assignRole('Staff');

        // Create Kepala Unit IT
        $kepalaItUser = User::updateOrCreate(
            ['email' => 'kepala.it@kkusb.co.id'],
            [
                'name' => 'Kepala Unit IT',
                'nik' => '10000002',
                'password' => Hash::make('kepala123'),
                'unit_id' => $defaultUnit->id,
            ]
        );
        $kepalaItUser->assignRole('Kepala Unit');

        // Create Kepala Unit HRD
        $hrdUnit = Unit::where('code', 'HRD')->first();
        $kepalaHrdUser = User::updateOrCreate(
            ['email' => 'kepala.hrd@kkusb.co.id'],
            [
                'name' => 'Kepala Unit HRD',
                'nik' => '10000003',
                'password' => Hash::make('kepala123'),
                'unit_id' => $hrdUnit ? $hrdUnit->id : $defaultUnit->id,
            ]
        );
        $kepalaHrdUser->assignRole('Kepala Unit');
    }
}
