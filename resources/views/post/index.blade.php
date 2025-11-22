<!DOCTYPE html>
<html>
<head>
    <title>Posts & Comments</title>
</head>
<body>

    <h1>Posts</h1>

    <!-- Create Post Button -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('posts.create') }}"
           style="padding:10px 15px; background:#3490dc; color:white; text-decoration:none; border-radius:5px;">
            + Create New Post
        </a>
    </div>

    @foreach ($posts as $post)
        <div style="border:1px solid #ddd; padding:10px; margin-bottom:15px;">
            <h2>{{ $post->title }}</h2>

            <h4>Comments:</h4>
            <ul>

                @forelse ($post->comments as $comment)
                    <li>{{ $comment->describtion }}</li>
                    
              
                @empty
                    <li>No comments yet.</li>
                       
                @endforelse
                 <!-- زر / form إضافة ملاحظة -->
    <form action="{{ route('comments.store') }}" method="POST" style="margin-top:10px;">
        @csrf
        <input type="hidden" name="post_id" value="{{ $post->id }}">
        <input type="text" name="describtion" placeholder="Add a comment" required>
        <button type="submit">Add Comment</button>
    </form>
            </ul>
        </div>
    @endforeach
<div style="width: fit-content; font-size: 12px; margin-top: 10px;">
   {{ $posts->links('pagination::simple-tailwind') }}
</div>
</body>
</html>
