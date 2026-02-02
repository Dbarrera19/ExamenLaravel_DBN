<?php

/*
 * Script de verificación del Sistema de Blog DBN
 * Ejecuta esto en: php artisan tinker
 * 
 * Luego copia y pega los siguientes comandos:
 */

// 1. Verificar la cantidad de datos
echo "=== INFORMACIÓN DE LA BASE DE DATOS ===\n";
$postCount = \App\Models\Post::count();
$userCount = \App\Models\User::count();
$commentCount = \App\Models\Comment::count();

echo "Total de usuarios: $userCount\n";
echo "Total de posts: $postCount\n";
echo "Total de comentarios: $commentCount\n\n";

// 2. Mostrar eager loading optimizado
echo "=== EAGER LOADING (SIN N+1 QUERIES) ===\n";
$posts = \App\Models\Post::with(['user', 'comments.user'])->limit(3)->get();

foreach ($posts as $post) {
    echo "Título: {$post->title}\n";
    echo "Autor: {$post->user->name}\n";
    echo "Comentarios: {$post->comments->count()}\n";
    
    foreach ($post->comments as $comment) {
        echo "  - {$comment->user->name}: {$comment->content}\n";
    }
    echo "\n";
}

// 3. Mostrar un usuario con sus posts y comentarios
echo "=== USUARIO CON SUS POSTS Y COMENTARIOS ===\n";
$user = \App\Models\User::with(['posts.comments', 'comments.post'])->first();

echo "Nombre: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Posts creados: {$user->posts->count()}\n";
echo "Comentarios realizados: {$user->comments->count()}\n\n";

// 4. Consulta directa del controlador
echo "=== SIMULAR CONTROLADOR ===\n";
$posts = \App\Models\Post::with(['user', 'comments.user'])->get();
echo "Posts cargados con eager loading: {$posts->count()}\n";
echo "Primer post: {$posts->first()->title}\n";
echo "Primer comentario del primer post: {$posts->first()->comments->first()->content}\n";
