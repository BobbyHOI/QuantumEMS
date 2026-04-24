<?php

use Illuminate\Database\Seeder;
use App\Role;
use App\Permission;
use App\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $developer = Role::where('slug', 'web-developer')->first();
        $manager = Role::where('slug', 'project-manager')->first();
        $createLeave = Permission::where('slug', 'create-leave')->first();
        $viewUsers = Permission::where('slug', 'view-users')->first();

        $user1 = new User();
        $user1->first_name = 'jb';
        $user1->last_name = 'biggie';
        $user1->phone_no = '1234567890';
        $user1->email = 'jb@gmail.com';
        $user1->email_verified_at = '2020-07-22 22:17:26';
        $user1->password = bcrypt('123456789');
        $user1->status = 1;
        $user1->work_week_id = NULL;
        $user1->save();
        $user1->roles()->attach($developer);
        $user1->permissions()->attach($createLeave);


        $user2 = new User();
        $user2->first_name = 'Aj';
        $user2->last_name = 'Lal';
        $user2->phone_no = '1234567890';
        $user2->email = 'aj@gmail.com';
        $user2->email_verified_at = '2020-07-22 22:17:26';
        $user2->password = bcrypt('123456789');
        $user2->status = 1;
        $user2->work_week_id = NULL;
        $user2->save();
        $user2->roles()->attach($manager);
        $user2->permissions()->attach($viewUsers);
    }
}
