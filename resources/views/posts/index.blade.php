@extends('layouts.app')



@section('index')
    <!-- POSTS SECTION -->
    <div class="container mt-5">
        <h2 class="mb-4 font-weight-bold">All Posts</h2>

        @if (count($posts) === 0)
            <div class="alert alert-info">
                No posts available. <a href="{{ route('posts.create') }}">Create one?</a>
            </div>
        @endif

        <div class="row">
            @foreach ($posts as $post)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <!-- User Info -->
                            <h6 class="text-muted mb-2">
                                Posted by: <strong>{{ $post['user_name'] }}</strong>
                                <br>
                                <small>User ID: {{ $post['user_id'] }}</small>
                            </h6>

                            <!-- Post Title -->
                            <h5 class="card-title font-weight-bold">
                                {{ $post['title'] }}
                            </h5>

                            <!-- Post Description -->
                            <p class="card-text text-muted">
                                {{ $post['description'] }}
                            </p>

                            <!-- Post ID -->
                            <small class="text-secondary">
                                Post ID: {{ $post['id'] }}
                            </small>
                        </div>

                        <a href="{{ route('posts.show', $post['id']) }}" class="btn btn-outline-primary btn-sm">
                            View Details
                        </a>

                        <a href="{{ route('posts.edit', $post['id']) }}" class="btn btn-warning">Edit Post</a>


                        <form method="POST" action="{{ route('posts.destroy', $post['id']) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>

                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
