<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Blog DBN</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .back-link {
            color: #333;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .post-detail {
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
        }
        
        h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 15px;
            line-height: 1.3;
        }
        
        .post-meta {
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 30px;
            color: #666;
        }
        
        .post-author {
            font-size: 1em;
            color: #333;
            font-weight: bold;
        }
        
        .post-date {
            color: #999;
            font-size: 0.9em;
            margin-top: 5px;
        }
        
        .post-content {
            color: #555;
            line-height: 1.8;
            font-size: 1em;
            margin-bottom: 30px;
        }
        
        .comments-section {
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .comments-title {
            font-size: 1.3em;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .comment-item {
            background: #fafafa;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }
        
        .comment-author {
            color: #333;
            font-weight: bold;
            font-size: 0.95em;
            margin-bottom: 5px;
        }
        
        .comment-content {
            color: #666;
            line-height: 1.6;
            margin-bottom: 8px;
        }
        
        .comment-date {
            color: #999;
            font-size: 0.85em;
        }
        
        .no-comments {
            background: #fafafa;
            padding: 15px;
            text-align: center;
            color: #999;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('blog.index') }}" class="back-link">Volver a Posts</a>
        
        <div class="post-detail">
            <h1>{{ $post->title }}</h1>
            
            <div class="post-meta">
                <p class="post-author">Autor: {{ $post->user->name }}</p>
                <p class="post-date">Publicado: {{ $post->created_at->format('d de F de Y, H:i') }}</p>
            </div>
            
            <p class="post-content">{{ $post->content }}</p>
            
            <div class="comments-section">
                <h2 class="comments-title">Comentarios ({{ $post->comments->count() }})</h2>
                
                @forelse($post->comments as $comment)
                    <div class="comment-item">
                        <div class="comment-author">{{ $comment->user->name }}</div>
                        <div class="comment-content">{{ $comment->content }}</div>
                        <div class="comment-date">{{ $comment->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                @empty
                    <div class="no-comments">
                        No hay comentarios
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
