<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Posts DBN</title>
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
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
        }
        
        .post-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
        
        .post-title {
            font-size: 1.5em;
            color: #333;
            margin-bottom: 10px;
        }
        
        .post-author {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .post-date {
            color: #999;
            font-size: 0.85em;
            margin-bottom: 15px;
        }
        
        .post-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .comments-section {
            background-color: #fafafa;
            padding: 15px;
            margin-top: 15px;
            border: 1px solid #eee;
        }
        
        .comments-title {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1em;
        }
        
        .comment {
            background: white;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
        }
        
        .comment-author {
            color: #333;
            font-weight: bold;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .comment-content {
            color: #666;
            font-size: 0.9em;
            line-height: 1.5;
        }
        
        .comment-date {
            color: #999;
            font-size: 0.8em;
            margin-top: 5px;
        }
        
        .no-comments {
            color: #999;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Blog DBN</h1>
        
        @forelse($posts as $post)
            <div class="post-card">
                <h2 class="post-title">{{ $post->title }}</h2>
                <p class="post-author">Autor: {{ $post->user->name }}</p>
                <p class="post-date">Publicado: {{ $post->created_at->format('d/m/Y H:i') }}</p>
                
                <p class="post-content">{{ Str::limit($post->content, 200) }}</p>
                
                <div class="comments-section">
                    <div class="comments-title">Comentarios ({{ $post->comments->count() }})</div>
                    
                    @forelse($post->comments as $comment)
                        <div class="comment">
                            <div class="comment-author">{{ $comment->user->name }}</div>
                            <div class="comment-content">{{ $comment->content }}</div>
                            <div class="comment-date">{{ $comment->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    @empty
                        <div class="no-comments">No hay comentarios</div>
                    @endforelse
                </div>
            </div>
        @empty
            <p style="text-align: center;">No hay posts disponibles</p>
        @endforelse
    </div>
</body>
</html>
