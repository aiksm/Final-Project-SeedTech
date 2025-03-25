
@extends('layouts.app')

@section('content')

<div class="search-button">
    <nav class="navbar navbar-light bg-light">
        <form class="form-inline d-flex" action="{{ route('search') }}" method="GET">
            <input name="search" class="form-control me-3" type="search" placeholder="Search" aria-label="Search" value="{{ request('search') }}">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">🔍</button>
        </form>
    </nav>
</div>

{{-- 検索ワードがある場合のみ表示 --}}
@if(request('search'))
    <p class="mt-3">🔎 Searching results for 「{{ request('search') }}」</p>

    {{-- Post List --}}
    <div id="post-list">
        @if($posts && $posts->isEmpty())
            <p class="text-muted">No Results Found</p>
        @else
            @foreach($posts as $post)
                <div class="card mb-3 border-0" style="max-width: 540px;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ asset('storage/' . $post->image_at) }}" class="img-fluid rounded-start fade-img" alt="...">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text">{{ $post->body }}</p>
                                <p class="card-text"><small class="text-muted">{{ $post->created_at }}</small></p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach  
        @endif
    </div>
@endif

<br>
{{-- 🌟 おすすめ投稿（ランダム表示） --}}
@if($recommendedPosts->isNotEmpty())
    <h3>✨You might like these...</h3>
    <div class="recommendations">
        @foreach($recommendedPosts as $post)
            <div class="card mb-3 border-0" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ asset('storage/'.$post->image_at) }}" class="img-fluid rounded-start fade-img" alt="...">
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
                </div>
            </div>
        @endforeach
    </div>
@endif
<br>

@endsection


<script src="{{ asset('js/search.js') }}"></script>



@section('footer')
    @include('layouts.footer')
@endsection
