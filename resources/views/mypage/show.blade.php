@extends('layouts.app')

<link rel="stylesheet" href="{{ asset("/assets/css/mypage.show.css") }}">


@section('content')


<div class="container">
    <div class="profile-container">

    <h1>{{ $user->name }}</h1>

    {{-- <div class="card p-4"> --}}
        <div class="text-center">
            <div id="Profile-img">
            @if ($user->avatar)
                <a href="{{ route('mypage.edit') }}"><img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle" width="120" height="110"></a>
            @else
                <a href="{{ route('mypage.edit') }}"><i class="fas fa-user-circle fa-6x"></i></a>
            </div>
                {{-- <img src="" class="rounded-circle"> --}}
            @endif
        </div>
    </div>
    
        <br>
        {{-- <h3 class="mt-3">{{ $user->name }}</h3> --}}
        {{-- <p>{{ $user->email }}</p> --}}
        {{-- <p>Profile:</p> --}}
            {{-- <input type="text" name="title" class="form-control" style="border: none; outline; none"> --}}
        

        <br>
        <div class="Edit-Btn">
        <a href="{{ route('mypage.edit') }}" class="btn btn-primary">Edit Profile</a>
        </div>
    {{-- </div> --}}
</div>


<br>
<div class="PostHistory">
    <ul>Your history of sharing...</ul>
    
    @if ($posts->isEmpty())
      <p>Non Post yet</p>
    @else
    <div class="Post">
        @foreach ($posts as $post)
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('storage/' . $post->image_at) }}" class="img-fluid rounded-start fade-img" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="card-text">{{ $post->body }}</p>
                <p class="card-text">{{ $post->genre }}</p>
                <p class="card-text">{{ $post->locate }}</p>
                <p class="card-text"><small class="text-muted">{{ $post->created_at }}</small></p>
                </div>
            </div>


            <form action="{{ route('posts.edit', $post->id) }}" method="GET">
                <div id="PostEdit-btn">
                    <button type="submit" class="btn btn-primary">Edit</button>
                </div>
            </form>

            
            </div>
        </div>
        @endforeach
    @endif



    {{-- @if ($posts->isEmpty())
      <p>Non Post yet</p>
    @else
    <div class="Post">
        @foreach ($posts as $post)
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('storage/' . $post->image_at) }}" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="card-text">{{ $post->body }}</p>
                <p class="card-text"><small class="text-muted">{{ $post->created_at }}</small></p>
                </div>
            </div>

            <form action="{{ route('posts.edit', $post->id) }}" method="GET">
                <div class="Edit-btn">
                    <button type="submit" class="btn btn-primary">Edit</button>
                </div>
            </form>

            </div>
        </div>
        @endforeach
    @endif --}}

    {{-- @if ($posts->isEmpty())
      <p>Non Post yet</p>
    @else
    <div class="Post">
        @foreach ($posts as $post)
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('storage/' . $post->image_at) }}" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="card-text">{{ $post->body }}</p>
                <p class="card-text"><small class="text-muted">{{ $post->created_at }}</small></p>
                </div>
            </div>

            <form action="{{ route('posts.edit', $post->id) }}" method="GET">
                <div class="Edit-btn">
                    <button type="submit" class="btn btn-primary">Edit</button>
                </div>
            </form>


            </div>
        </div>
        @endforeach
    @endif --}}


        {{-- <br>
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
            <div class="col-md-4">
                <img src="..." class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                </div>
            </div>
            </div>
        </div>

        <br>
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
            <div class="col-md-4">
                <img src="..." class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                </div>
            </div>
            </div>
        </div>
    </div>
</div> --}}
<br>
@endsection

<script src="{{ asset('js/mypage.js') }}"></script>



@section('footer')
    @include('layouts.footer')
@endsection

{{-- "https://via.placeholder.com/100" --}}

