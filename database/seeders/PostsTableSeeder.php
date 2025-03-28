<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str;


class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('en_US');

        $startDate = strtotime('2025-02-01');
        $endDate = strtotime('2025-03-28');

        $genres = ['Food', 'Cafe/Restaurant', 'Event', 'Others'];
        $locations = ['lapu-lapu', 'maribago', 'mandaue', 'ITpark', 'liloan', 'talamban', 'Mabolo',  'talisay'];

        $posts = [];

        function getFoodName() {
            $foods = ['Truffle Burger', 'Matcha Croissant', 'Spicy Ramen', 'Vegan Sushi', 'Chocolate Lava Cake'];
            return $foods[array_rand($foods)];
        }

        for ($i = 0; $i < 5; $i++) {
            $created_at = date('Y-m-d H:i:s', rand($startDate, $endDate));

            // ジャンルをランダムに選択
            $genre = $faker->randomElement($genres);

            // 各ジャンルに応じたタイトルを設定
            if ($genre === 'Food') {
                $title = Str::limit(getFoodName(), 20); // 20文字以内に制限
            } elseif ($genre === 'Cafe/Restaurant') {
                $title = Str::limit($faker->company, 20);
            } elseif ($genre === 'Event') {
                $title = Str::limit($faker->sentence(3), 20);
            } else {
                $title = Str::limit($faker->words(3, true), 20);
            }

            // 場所をランダムに選択
            $locate = $faker->randomElement($locations);
        
            // 画像カテゴリを genre に応じて設定
            if ($genre === 'Food') {
                $imageCategory = 'food';
            } elseif ($genre === 'Cafe/Restaurant') {
                $imageCategory = 'restaurant';
            } elseif ($genre === 'Event') {
                $imageCategory = 'event';
            } else {
                $imageCategory = 'city'; // その他のジャンルの画像
            }

            // 画像URLを生成
            $imageUrl = $faker->imageUrl(640, 480, $imageCategory);

            $body = Str::limit($faker->text,  100);

            $posts[] = [
                'title' => $title, // 最大20文字
                'body' => $body,// 最大140文字
                'locate' => $locate,
                'user_id' => rand(1, 10), // 1〜2のランダムなユーザーID
                'genre' => $genre,
                'image_at' => $imageUrl, // ジャンルごとの画像
                'created_at' => $created_at,
                'updated_at' => $created_at,
            ];
        }

        DB::table('posts')->insert($posts);
    }
}