@extends('youtube')

@section('content')
<h2 class="text-center mt-5">Show users</h2>

<div class="container  mt-5">
    <div class="card mt-5" style="margin: 0 10rem;">
        <div class="card-body">
            <table class="table table-info table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">text</th>
                        <th colspan="2" scope="col">discription</th>
                        <th colspan="2" scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($posts as $post )
                    <tr>
                        <th scope="row">{{ $post->id }}</th>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->discription }}</td>
                        <td><a class="btn btn-info" href="?edit=<?= $post['id'] ?>">Edit</a></td>
                        <td><a class="btn btn-danger" href="?delete=<?= $post['id'] ?>">Delete</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection