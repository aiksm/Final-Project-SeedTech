@extends('layouts.app')

<link rel="stylesheet" href="{{ asset("/assets/css/create.css") }}">

@section('content')



<form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="container">
        <br>
                    
        <img id="preview" src="{{ asset('storage/' . $post->image_at) }}" alt="preview" style="max-width: 100%">
        {{-- @dd($post->image) --}}
        <br>

        <br>
        <input type="file" id="imageInput" accept="image/*" name="image">
        

        <div class="card-body">
            <br>
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}">
            <br>
            <label class="form-label">Text</label>
            <textarea name="body" class="form-control" cols="3" rows="3">{{ old('body', $post->body) }}</textarea>
            <br>
            <label class="form-label">Tag</label>
            <select class="form-select" name="genre" aria-label="Default select example">
                <option selected>Open this select menu</option>
                <option value="0" {{ $post->genre == 0 ? 'selected' : '' }}>Food</option>
                <option value="1" {{ $post->genre == 1 ? 'selected' : '' }}>Cafe/Restaurant</option>
                <option value="2" {{ $post->genre == 2 ? 'selected' : '' }}>Event</option>
                <option value="3" {{ $post->genre == 3 ? 'selected' : '' }}>Others</option>
            </select>
            <br>
            <label class="form-label">Location</label>
            <select class="form-select" name="locate" id="locateSelect">
                <option selected>Open this select menu</option>
                <option value="0" {{ $post->locate == 0 ? 'selected' : '' }}>One</option>
                <option value="1" {{ $post->locate == 1 ? 'selected' : '' }}>Two</option>
                <option value="2" {{ $post->locate == 2 ? 'selected' : '' }}>Three</option>
                <option value="custom" {{ !in_array($post->locate, ['One', 'Two', 'Three']) ? 'selected' : '' }}>
                    Other (Enter manually)
                </option>
            </select>

            <input type="text" class="form-control mt-2 {{ in_array($post->locate, ['One', 'Two', 'Three']) ? 'd-none' : '' }}" 
                    id="customLocation" name="custom_locate" 
                    value="{{ !in_array($post->locate, ['One', 'Two', 'Three']) ? $post->locate : '' }}" 
                    placeholder="Enter location manually">


            <br>
            <div class="Share-btn">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>

            <div id="Cancel-btn">
                <a class="btn btn-link" href="{{ url('mypage') }}">
                    {{ __('Cancel') }}
                </a>
            </div>
        </div>
    </div>
</form> 


<div id="Delete_button">
<form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Do you really want to delete this post?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Delete Post</button>
</form>
</div>


<script src="{{ asset('js/imagePreview.js') }}"></script>


@endsection

@section('footer')
    @include('layouts.footer')
@endsection
