@extends('layouts.app')

<link rel="stylesheet" href="{{ asset("/assets/css/create.css") }}">

@section('content')



<form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')


    {{-- **全体のエラーメッセージを表示** --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    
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
                <option selected disabled>Open this select menu</option>
                <option value="Food" {{ $post->genre == 'Food' ? 'selected' : '' }}>Food</option>
                <option value="Cafe/Restaurant" {{ $post->genre == 'Cafe/Restaurant' ? 'selected' : '' }}>Cafe/Restaurant</option>
                <option value="Event" {{ $post->genre == 'Event' ? 'selected' : '' }}>Event</option>
                <option value="Others" {{ $post->genre == 'Others' ? 'selected' : '' }}>Others</option>
            </select>
            <br>
            <label class="form-label">Location</label>
            <select class="form-select" name="locate" id="locateSelect">
                <option selected disabled>Open this select menu</option>
                <option value="ITpark" {{ $post->locate == 'ITpark' ? 'selected' : '' }}>ITpark</option>
                <option value="downtown" {{ $post->locate == 'downtown' ? 'selected' : '' }}>Downtown</option>
                <option value="lapu-lapu" {{ $post->locate == 'lapu-lapu' ? 'selected' : '' }}>Lapu-lapu</option>
                <option value="maribago" {{ $post->locate == 'maribago' ? 'selected' : '' }}>Maribago</option>
                <option value="mandaue" {{ $post->locate == 'mandaue' ? 'selected' : '' }}>Mandaue</option>
                <option value="liloan" {{ $post->locate == 'liloan' ? 'selected' : '' }}>Liloan</option>
                <option value="talamban" {{ $post->locate == 'talamban' ? 'selected' : '' }}>Talamban</option>
                <option value="mabolo" {{ $post->locate == 'mabolo' ? 'selected' : '' }}>Mabolo</option>
                <option value="talisay" {{ $post->locate == 'talisay' ? 'selected' : '' }}>Talisay</option>
                <option value="custom" {{ !in_array($post->locate, ['itpark', 'downtown', 'lapu-lapu', 'maribago', 'mandaue', 'liloan', 'talamban', 'mabolo', 'talisay']) ? 'selected' : '' }}>
                    Other (Typing location)
                </option>
            </select>

            <input type="text" class="form-control mt-2 {{ in_array($post->locate, ['itpark', 'downtown', 'lapu-lapu', 'maribago', 'mandaue', 'liloan', 'talamban', 'mabolo', 'talisay']) ? 'd-none' : '' }}" 
        id="customLocation" name="custom_locate" 
        value="{{ !in_array($post->locate, ['itpark', 'downtown', 'lapu-lapu', 'maribago', 'mandaue', 'liloan', 'talamban', 'mabolo', 'talisay']) ? $post->locate : '' }}" 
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
