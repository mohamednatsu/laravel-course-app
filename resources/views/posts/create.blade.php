<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">

        <h2 class="mb-4 font-weight-bold">Create New Post</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf

                    <!-- User Name -->
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">User Name</label>
                        <input type="text" name="user_name" class="form-control" required>
                    </div>

                    <!-- Title -->
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Post Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <!-- Description -->
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Description</label>
                        <textarea name="description" rows="5" class="form-control" required></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Create Post</button>

                    <a href="{{ url()->previous() }}" class="btn btn-secondary ml-2">Back</a>
                </form>

            </div>
        </div>

    </div>

    <script src="https://unpkg.com/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://unpkg.com/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>

</html>
