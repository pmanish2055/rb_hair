<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRolesPermissionsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('group')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('permission_role')) {
            Schema::create('permission_role', function (Blueprint $table) {
                $table->unsignedInteger('permission_id');
                $table->unsignedInteger('role_id');
                $table->primary(['permission_id', 'role_id']);
            });
        }

        if (!Schema::hasTable('role_user')) {
            Schema::create('role_user', function (Blueprint $table) {
                $table->unsignedInteger('role_id');
                $table->unsignedInteger('user_id');
                $table->primary(['role_id', 'user_id']);
            });
        }

        $now = now();

        $perms = [
            ['Dashboard', 'dashboard.view', 'View Dashboard'],
            ['Banners', 'banners.manage', 'Manage Banners'],
            ['Hero Section', 'hero.manage', 'Manage Hero Section'],
            ['Albums', 'albums.manage', 'Manage Albums'],
            ['Services', 'services.manage', 'Manage Services'],
            ['Products', 'products.manage', 'Manage Products'],
            ['Menus', 'menus.manage', 'Manage Menus'],
            ['Careers', 'careers.manage', 'Manage Careers'],
            ['Team', 'team.manage', 'Manage Team / Staffs'],
            ['Testimonials', 'testimonials.manage', 'Manage Testimonials'],
            ['Subscribers', 'subscribers.manage', 'Manage Subscribers'],
            ['SEO', 'seo.manage', 'Manage SEO'],
            ['Site Settings', 'settings.manage', 'Manage Site Settings'],
            ['Users', 'users.manage', 'Manage Admin / Staff Users'],
            ['Staff Details', 'staff.manage', 'Manage Staff Details'],
            ['System Infography', 'infography.view', 'View System Infography'],
            ['Clients', 'clients.manage', 'Manage Clients'],
            ['Bookings', 'bookings.manage', 'Manage Bookings'],
            ['Pickup Data', 'pickup.manage', 'Manage Pick Up Data'],
            ['Disable Time', 'disable-time.manage', 'Manage Disable Time'],
            ['Roles', 'roles.manage', 'Manage Roles & Permissions'],
        ];

        foreach ($perms as $p) {
            if (!DB::table('permissions')->where('slug', $p[1])->exists()) {
                DB::table('permissions')->insert([
                    'group' => $p[0],
                    'slug' => $p[1],
                    'name' => $p[2],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $roles = [
            ['Super Admin', 'superadmin', 'Full system access'],
            ['Admin', 'moderator', 'Admin access'],
            ['Staff', 'others', 'Staff access'],
        ];
        foreach ($roles as $r) {
            if (!DB::table('roles')->where('slug', $r[1])->exists()) {
                DB::table('roles')->insert([
                    'name' => $r[0],
                    'slug' => $r[1],
                    'description' => $r[2],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $allPermIds = DB::table('permissions')->pluck('id')->all();
        $superRoleId = DB::table('roles')->where('slug', 'superadmin')->value('id');
        $adminRoleId = DB::table('roles')->where('slug', 'moderator')->value('id');
        $staffRoleId = DB::table('roles')->where('slug', 'others')->value('id');

        $syncRolePerms = function ($roleId, array $permIds) {
            if (!$roleId) {
                return;
            }
            foreach ($permIds as $pid) {
                DB::table('permission_role')->insertOrIgnore([
                    'permission_id' => $pid,
                    'role_id' => $roleId,
                ]);
            }
        };

        $syncRolePerms($superRoleId, $allPermIds);

        $adminPermIds = DB::table('permissions')->where('slug', '!=', 'roles.manage')->pluck('id')->all();
        $syncRolePerms($adminRoleId, $adminPermIds);

        $staffSlugs = ['dashboard.view', 'clients.manage', 'bookings.manage', 'pickup.manage', 'disable-time.manage'];
        $staffPermIds = DB::table('permissions')->whereIn('slug', $staffSlugs)->pluck('id')->all();
        $syncRolePerms($staffRoleId, $staffPermIds);

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            $users = DB::table('users')->select('id', 'role')->get();
            foreach ($users as $u) {
                $rid = null;
                if ($u->role === 'superadmin') {
                    $rid = $superRoleId;
                } elseif ($u->role === 'moderator') {
                    $rid = $adminRoleId;
                } elseif ($u->role === 'others') {
                    $rid = $staffRoleId;
                }
                if ($rid) {
                    DB::table('role_user')->insertOrIgnore([
                        'role_id' => $rid,
                        'user_id' => $u->id,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
}
