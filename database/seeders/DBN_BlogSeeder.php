<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DBN_BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 5 usuarios
        $users = User::factory(5)->create();

        // Crear 10 posts con comentarios para cada usuario
        $users->each(function ($user) {
            // Crear 2 posts por usuario
            Post::factory(2)
                ->for($user)
                ->has(Comment::factory(3)->for($user), 'comments')
                ->create();
        });

        // Crear comentarios adicionales de otros usuarios en posts existentes
        $posts = Post::all();
        $posts->each(function ($post) use ($users) {
            // Cada post recibe 2 comentarios adicionales de usuarios aleatorios
            Comment::factory(2)->for($post)->for($users->random())->create();
        });
    }
}
