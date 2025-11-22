<!DOCTYPE html>
<html>
<head>
    <title>Create New Post</title>
</head>
<body>

    <h1>Create New Post</h1>

    <!-- Back to posts -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('posts.index') }}"
           style="padding:8px 12px; background:#6c757d; color:white; text-decoration:none; border-radius:5px;">
            ← Back to Posts
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom:15px;">
            <label for="title">Post Title:</label><br>
            <input type="text" name="title" id="title" required
                   style="width:300px; padding:8px; margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="title">Post Author:</label><br>
            <input type="text" name="author" id="author" required
                   style="width:300px; padding:8px; margin-top:5px;">
        </div>

        <button type="submit"
                style="padding:10px 15px; background:#38c172; color:white; border:none; border-radius:5px; cursor:pointer;">
            Save Post
        </button>
    </form>

</body>
</html>
