<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Post</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">

        <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">← Back</a>

        <div class="card shadow-sm">
            <div class="card-body">

                <h3 class="font-weight-bold mb-3">{{ $post['title'] }}</h3>

                <h6 class="text-muted">
                    Posted by: <strong>{{ $post['user_name'] }}</strong><br>
                    User ID: {{ $post['user_id'] }}<br>
                    Post ID: {{ $post['id'] }}
                </h6>

                <hr>

                <p class="mt-3">
                    {{ $post['description'] }}
                </p>

            </div>
        </div>
    </div>

    <script src="https://unpkg.com/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://unpkg.com/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>

</html>
