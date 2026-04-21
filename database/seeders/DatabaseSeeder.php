<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\Permission;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\UserGroup;
use App\Modules\SLA\Models\SLAPolicy;
use App\Modules\Tickets\Models\TicketCategory;
use App\Core\ModuleRegistry;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Roles ─────────────────────────────────────
        $roles = [
            ['name' => 'Ultra Super Admin', 'slug' => 'ultra-super-admin', 'description' => 'Full system access, no restrictions', 'level' => 100, 'is_system' => true],
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'All modules, cannot modify Ultra SA', 'level' => 80, 'is_system' => true],
            ['name' => 'Sub Super Admin', 'slug' => 'sub-super-admin', 'description' => 'Manages Admins + Users, module-scoped', 'level' => 60, 'is_system' => true],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Manages Users, ticket management', 'level' => 40, 'is_system' => true],
            ['name' => 'User', 'slug' => 'user', 'description' => 'Own tickets, limited views', 'level' => 20, 'is_system' => true],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['slug' => $roleData['slug']], $roleData);
        }

        // ─── Permissions ───────────────────────────────
        $allPermissions = ModuleRegistry::allPermissions();
        foreach ($allPermissions as $perm) {
            Permission::firstOrCreate(
                ['slug' => $perm['slug']],
                ['module' => $perm['module'], 'name' => $perm['name'], 'slug' => $perm['slug']]
            );
        }

        // Grant all permissions to Super Admin and above
        $allPermIds = Permission::pluck('id')->toArray();
        $superAdminRoles = Role::where('level', '>=', 60)->get();
        foreach ($superAdminRoles as $role) {
            $role->permissions()->sync($allPermIds);
        }

        // Grant basic permissions to Admin
        $adminRole = Role::where('slug', 'admin')->first();
        $adminPerms = Permission::whereIn('slug', [
            'tickets.view', 'tickets.create', 'tickets.edit', 'tickets.assign', 'tickets.close',
            'notes.view', 'notes.create', 'notes.edit', 'notes.internal.view',
            'workflow.transition', 'workflow.assign', 'workflow.history.view',
            'sla.view', 'dashboard.view',
            'auth.users.view', 'auth.users.create', 'auth.users.edit',
        ])->pluck('id')->toArray();
        $adminRole->permissions()->sync($adminPerms);

        // Grant base permissions to User
        $userRole = Role::where('slug', 'user')->first();
        $userPerms = Permission::whereIn('slug', [
            'tickets.view', 'tickets.create',
            'notes.view', 'notes.create',
            'dashboard.view',
        ])->pluck('id')->toArray();
        $userRole->permissions()->sync($userPerms);

        // ─── Default Users ─────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@nexus-itsm.local'],
            [
                'name'     => 'System Administrator',
                'password' => Hash::make('admin123'),
                'uuid'     => Str::uuid()->toString(),
                'is_active' => true,
                'force_password_change' => false,
            ]
        );
        $admin->syncRoles([Role::where('slug', 'ultra-super-admin')->first()->id]);

        $agent = User::firstOrCreate(
            ['email' => 'agent@nexus-itsm.local'],
            [
                'name'     => 'Support Agent',
                'password' => Hash::make('agent123'),
                'uuid'     => Str::uuid()->toString(),
                'is_active' => true,
                'force_password_change' => false,
            ]
        );
        $agent->syncRoles([Role::where('slug', 'admin')->first()->id]);

        $user = User::firstOrCreate(
            ['email' => 'user@nexus-itsm.local'],
            [
                'name'     => 'John Doe',
                'password' => Hash::make('user123'),
                'uuid'     => Str::uuid()->toString(),
                'is_active' => true,
                'force_password_change' => false,
            ]
        );
        $user->syncRoles([Role::where('slug', 'user')->first()->id]);

        // ─── User Groups ───────────────────────────────
        $itSupport = UserGroup::firstOrCreate(['name' => 'IT Support'], ['description' => 'First-level IT support team']);
        $network = UserGroup::firstOrCreate(['name' => 'Network Operations'], ['description' => 'Network infrastructure team']);
        $devOps = UserGroup::firstOrCreate(['name' => 'DevOps'], ['description' => 'Development operations team']);

        $itSupport->addMember($agent, true);
        $itSupport->addMember($user);

        // ─── SLA Policies ──────────────────────────────
        $slaPolicies = [
            ['name' => 'Low Priority SLA', 'priority' => 'low', 'response_time_minutes' => 480, 'resolution_time_minutes' => 4320, 'business_hours_only' => true],
            ['name' => 'Medium Priority SLA', 'priority' => 'medium', 'response_time_minutes' => 240, 'resolution_time_minutes' => 1440, 'business_hours_only' => true],
            ['name' => 'High Priority SLA', 'priority' => 'high', 'response_time_minutes' => 60, 'resolution_time_minutes' => 480, 'business_hours_only' => true],
            ['name' => 'Critical Priority SLA', 'priority' => 'critical', 'response_time_minutes' => 15, 'resolution_time_minutes' => 120, 'business_hours_only' => false],
        ];

        foreach ($slaPolicies as $policy) {
            SLAPolicy::firstOrCreate(['priority' => $policy['priority']], $policy);
        }

        // ─── Ticket Categories ─────────────────────────
        $categories = [
            'Hardware' => ['Laptop', 'Desktop', 'Printer', 'Monitor', 'Peripheral'],
            'Software' => ['Operating System', 'Application', 'License', 'Update'],
            'Network' => ['Connectivity', 'VPN', 'Wi-Fi', 'Firewall'],
            'Access' => ['Account', 'Password Reset', 'Permission', 'Email'],
            'General' => ['Inquiry', 'Feedback', 'Other'],
        ];

        foreach ($categories as $parentName => $children) {
            $parent = TicketCategory::firstOrCreate(['name' => $parentName, 'parent_id' => null]);
            foreach ($children as $childName) {
                TicketCategory::firstOrCreate([
                    'name'      => $childName,
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
