<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('blogs')->insert([
            [
                'title' => 'Lập trình STM32 cơ bản',
                'content' => 'Bài viết hướng dẫn lập trình STM32 từ cơ bản đến nâng cao.',
                'author' => 'Nguyễn Văn Hân',
                'image' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Xây dựng hệ thống IoT cho nhà thông minh',
                'content' => 'Chia sẻ kinh nghiệm xây dựng hệ thống IoT thực tế, kết nối cảm biến và điều khiển thiết bị qua Internet.',
                'author' => 'Nguyễn Văn Hân',
                'image' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Tối ưu hóa website Laravel',
                'content' => 'Các kỹ thuật tối ưu hóa hiệu suất và bảo mật cho website Laravel.',
                'author' => 'Nguyễn Văn Hân',
                'image' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
