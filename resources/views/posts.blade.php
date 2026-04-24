<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .liked { color: red; }
        .not-liked { color: black; }

        .like-btn {
            border: none;
            background: none;
            font-size: 24px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>All Posts</h2>

@foreach($posts as $post)
    <div style="margin-bottom:20px; border:1px solid #ccc; padding:10px;">
        <p>{{ $post->content }}</p>

        <button
            type="button"
            class="like-btn {{ $post->likes == 1 ? 'liked' : 'not-liked' }}"
            data-id="{{ $post->id }}"
        >
            ♥
        </button>

        <span id="likes-{{ $post->id }}">{{ $post->likes }}</span>
    </div>
@endforeach

<script>
    document.querySelectorAll('.like-btn').forEach(function(btn) {
        btn.onclick = function() {
            let id = btn.dataset.id;

            fetch('/like-post/' + id, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(function(res) {
                return res.json();
            })
            .then(function(data) {
                document.getElementById('likes-' + id).innerText = data.likes;

                if (data.likes == 1) {
                    btn.className = 'like-btn liked';
                } else {
                    btn.className = 'like-btn not-liked';
                }
            });
        };
    });
</script>

</body>
</html>