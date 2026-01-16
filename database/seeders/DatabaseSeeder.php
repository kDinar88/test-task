<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use App\Models\VideoPost;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $testUser = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $users = User::factory(10)->create();
        $allUsers = $users->push($testUser);

        $newsItems = News::factory(15)->create();

        $videoPosts = VideoPost::factory(15)->create();

        foreach ($newsItems as $news) {
            $rootComments = Comment::factory(rand(3, 8))->create([
                'user_id' => $allUsers->random()->id,
                'commentable_type' => News::class,
                'commentable_id' => $news->id,
                'parent_id' => null,
            ]);

            foreach ($rootComments as $rootComment) {
                if (rand(0, 1)) {
                    $replies = Comment::factory(rand(1, 4))->create([
                        'user_id' => $allUsers->random()->id,
                        'commentable_type' => News::class,
                        'commentable_id' => $news->id,
                        'parent_id' => $rootComment->id,
                    ]);


                    foreach ($replies as $reply) {
                        if (rand(0, 1)) {
                            Comment::factory(rand(1, 2))->create([
                                'user_id' => $allUsers->random()->id,
                                'commentable_type' => News::class,
                                'commentable_id' => $news->id,
                                'parent_id' => $reply->id,
                            ]);
                        }
                    }
                }
            }
        }

        foreach ($videoPosts as $videoPost) {
            $rootComments = Comment::factory(rand(3, 8))->create([
                'user_id' => $allUsers->random()->id,
                'commentable_type' => VideoPost::class,
                'commentable_id' => $videoPost->id,
                'parent_id' => null,
            ]);

            foreach ($rootComments as $rootComment) {
                if (rand(0, 1)) {
                    Comment::factory(rand(1, 4))->create([
                        'user_id' => $allUsers->random()->id,
                        'commentable_type' => VideoPost::class,
                        'commentable_id' => $videoPost->id,
                        'parent_id' => $rootComment->id,
                    ]);
                }
            }
        }
    }
}
