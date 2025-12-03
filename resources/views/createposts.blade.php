@extends('youtube')

@section('content')
<h2 class="text-center mt-5">Create users</h2>
<div class="container  mt-5">
    <div class="card mt-5" style="margin: 0 10rem;">
        <div class="card-body">
            <form action="{{ route('storeposts') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="text" class="form-label">Text :</label>
                    <input class="form-control " name="title" id="text" type="text" placeholder="Enter your text :">
                </div>
                <div class="mb-3">
                    <label for="discription" class="form-label">discription :</label>
                    <input class="form-control " name="discription" type="tel" placeholder="Enter your discription :">
                </div>
                <input type="submit" class="btn btn-info form-control" name="submit_user">
            </form>
        </div>
    </div>
</div>

@endsection