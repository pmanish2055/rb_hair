<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('videos')) {
            Schema::create('videos', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('title');
                $table->text('description')->nullable();
                // file | youtube | instagram | tiktok | facebook | url
                $table->string('source_type', 20)->default('youtube');
                $table->string('video_url', 500)->nullable();
                $table->string('video_file')->nullable();
                $table->string('thumbnail')->nullable();
                $table->string('external_url', 500)->nullable();
                $table->enum('status', ['active', 'in_active'])->default('active');
                $table->integer('order')->nullable();
                $table->timestamps();
            });
        }

        // Permission: videos.manage (assigned to Super Admin + Moderator, like other website modules)
        if (Schema::hasTable('permissions')) {
            $now = now();

            if (!DB::table('permissions')->where('slug', 'videos.manage')->exists()) {
                DB::table('permissions')->insert([
                    'group' => 'Videos',
                    'slug' => 'videos.manage',
                    'name' => 'Manage Videos',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if (Schema::hasTable('roles') && Schema::hasTable('permission_role')) {
                $permId = DB::table('permissions')->where('slug', 'videos.manage')->value('id');
                $roleIds = DB::table('roles')->whereIn('slug', ['superadmin', 'moderator'])->pluck('id')->all();

                foreach ($roleIds as $roleId) {
                    DB::table('permission_role')->insertOrIgnore([
                        'permission_id' => $permId,
                        'role_id' => $roleId,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permissions')) {
            $permId = DB::table('permissions')->where('slug', 'videos.manage')->value('id');
            if ($permId) {
                if (Schema::hasTable('permission_role')) {
                    DB::table('permission_role')->where('permission_id', $permId)->delete();
                }
                DB::table('permissions')->where('id', $permId)->delete();
            }
        }

        Schema::dropIfExists('videos');
    }
};
