<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePhotosTable extends Migration
{
    public function up()
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('image')->default('default.png');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        if (!Schema::hasTable('permissions') || !Schema::hasTable('roles')) {
            return;
        }

        $now = now();
        $names = ['create_Photos', 'read_Photos', 'update_Photos', 'delete_Photos'];

        foreach ($names as $name) {
            $exists = DB::table('permissions')->where('name', $name)->exists();
            if (!$exists) {
                DB::table('permissions')->insert([
                    'name' => $name,
                    'display_name' => ucfirst(str_replace('_', ' ', $name)),
                    'description' => ucfirst(str_replace('_', ' ', $name)),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $roleId = DB::table('roles')->where('name', 'super_admin')->value('id');
        if (!$roleId) {
            return;
        }

        $permissionIds = DB::table('permissions')->whereIn('name', $names)->pluck('id');
        foreach ($permissionIds as $permissionId) {
            $attached = DB::table('permission_role')
                ->where('permission_id', $permissionId)
                ->where('role_id', $roleId)
                ->exists();
            if (!$attached) {
                DB::table('permission_role')->insert([
                    'permission_id' => $permissionId,
                    'role_id' => $roleId,
                ]);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('photos');
    }
}
