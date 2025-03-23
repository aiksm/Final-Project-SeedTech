@extends('layouts.app')

<link rel="stylesheet" href="{{ asset("/assets/css/create.css") }}">


@section('content')


<form action="{{ route('posts.store') }}" enctype="multipart/form-data" method="POST">
    @csrf
<div class="container">
                    <br>
                    
                        <img id="preview" src="" alt="preview" style="max-width: 100%; display: none;">
                        <br>
                        <input type="file" id="imageInput" accept="image/*" name="image">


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
                            <select class="form-select" name="locate" id="locateSelect">
                                <option selected>Open this select menu</option>
                                <option value="0">One</option>
                                <option value="1">Two</option>
                                <option value="2">Three</option>
                                <option value="custom">Other (Enter manually)</option>

                            </select>
                            <input type="text" class="form-control mt-2 d-none" id="customLocation" placeholder="Enter location manually">

                            <br>
                            <div class="Share-btn">
                            <button type="submit" class="btn btn-primary">Share</button>
                            </div>

                            <div id="Cancel-btn">
                                <a class="btn btn-link" href="{{ url('home') }}">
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
<script src="{{ asset('js/preview.js') }}"></script>


@endsection

@section('footer')
    @include('layouts.footer')
@endsection

<script src="{{ asset('js/custom.js') }}"></script>




{{-- "https://images.pexels.com/photos/31148856/pexels-photo-31148856/free-photo-of-elegant-cocktails-cheers-in-a-stylish-lounge.jpeg?auto=compress&cs=tinysrgb&w=600" --}}