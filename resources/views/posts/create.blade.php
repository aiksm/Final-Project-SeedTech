@extends('layouts.app')

<link rel="stylesheet" href="{{ asset("/assets/css/create.css") }}">


@section('content')


<form action="{{ route('posts.store') }}" enctype="multipart/form-data" method="POST">
    @csrf
<div class="container">
    {{-- <div class="row justify-content-center"> --}}
        {{-- <div class="col-md-8"> --}}
            {{-- <div class="card"> --}}
                {{-- <div class="card-group"> --}}
                    {{-- <div class="card"> --}}
                        <img src="https://images.pexels.com/photos/31148856/pexels-photo-31148856/free-photo-of-elegant-cocktails-cheers-in-a-stylish-lounge.jpeg?auto=compress&cs=tinysrgb&w=600" class="card-img-top" alt="...">
                        <div class="card-body">
                            <br>
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control">
                            <br>
                            <label class="form-label">Text</label>
                            <textarea name="body" class="form-control" cols="3" rows="3"></textarea>
                            <br>
                            <label class="form-label">Tag</label>
                            {{-- <input type="text" name="due_date" class="form-control"> --}}
                            <select class="form-select" aria-label="Default select example" name="genre">
                                <option selected>Open this select menu</option>
                                <option value="0">Food</option>
                                <option value="1">Cafe/Restaurant</option>
                                <option value="2">Event</option>
                                <option value="3">Others</option>
                            </select>
                            <br>
                            <label class="form-label">Location</label>
                            <select class="form-select" aria-label="Default select example" name="locate">
                                <option selected>Open this select menu</option>
                                <option value="0">One</option>
                                <option value="1">Two</option>
                                <option value="2">Three</option>
                            </select>
                            <br>
                            <input type="file" name="image">
                            <div class="Share-btn">
                            <button type="submit" class="btn btn-primary">Share</button>
                            </div>

                            <div id="Cancel-btn">
                                <a class="btn btn-link" href="{{ url('/') }}">
                                    {{ __('Cancel') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form> 

@endsection

@section('footer')
    @include('layouts.footer')
@endsection
