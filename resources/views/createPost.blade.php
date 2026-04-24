<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create post</title>
</head>
<body>
    <form action="/create-post" method="post">
        @csrf
        <label>Content</label>
        <input name="postdata">
        <button>Create</button>
    </form>
</body>
</html>