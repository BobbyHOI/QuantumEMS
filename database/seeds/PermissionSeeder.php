<?php

use Illuminate\Database\Seeder;
use App\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $viewUsers = new Permission();
        $viewUsers->name = 'View users';
        $viewUsers->slug = 'view-users';
        $viewUsers->status = 1;
        $viewUsers->save();

        $createLeaves = new Permission();
        $createLeaves->name = 'Create Leave';
        $createLeaves->slug = 'create-leave';
        $createLeaves->status = 1;
        $createLeaves->save();
    }
}
