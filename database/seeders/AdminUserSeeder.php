<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role; // Nếu có Model Role

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Tạo hoặc lấy Role Admin
        $roleAdminId = DB::table('roles')->where('name', 'Admin')->value('id');
        
        if (!$roleAdminId) {
            $roleAdminId = DB::table('roles')->insertGetId([
                'name' => 'Admin',
                'slug' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Tạo User Admin
        $user = User::updateOrCreate(
            ['email' => 'websitekiengiang@gmail.com'],
            [
                'name' => 'Admin System',
                'password' => Hash::make('hitourVN@mk123'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 3. Gắn Role cho User vào bảng trung gian users_roles (theo cấu trúc mà dự án cũ sử dụng)
        $hasRole = DB::table('users_roles')
            ->where('user_id', $user->id)
            ->where('role_id', $roleAdminId)
            ->exists();

        if (!$hasRole) {
            DB::table('users_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $roleAdminId,
            ]);
        }

        $this->command->info('Đã cấp tài khoản Admin: websitekiengiang@gmail.com / hitourVN@mk123');
    }
}
