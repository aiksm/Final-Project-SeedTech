@extends('layouts.app')

@section('content')



{{-- Search --}}
    <div class="search-button">
      <nav class="navbar navbar-light bg-light">
        <form class="form-inline d-flex" id="searchForm">
          <input id="searchInput" class="form-control me-3" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">🔍</button>
        </form>
      </nav>
    </div>


{{-- Categories --}}

      <div class="categories">
        <ul class="categories-list">
          <button class="filter-btn" data-genre="all">All 🔄</button>
          <button class="filter-btn" data-genre="0">Food🍴</button>
          <button class="filter-btn" data-genre="1">Cafe/Restaurant☕️</button> 
          <button class="filter-btn" data-genre="2">Event🚩</button>
          <button class="filter-btn" data-genre="3">Others</button>
        </ul>
      </div>    

      <div id="post-list">
        @foreach($posts as $post)
            
            <div class="card mb-3" style="max-width: 540px;" data-genre={{ $post->genre }}>
                <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ asset( 'storage/'.$post -> image_at) }}" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ $post->body }}</p>

                    <p class="card-text">{{ $post->genre }}</p>
                    {{-- <p class="card-text">{{ $post->locate }}</p> --}}
                    <p class="card-text"><small class="text-muted"></small>{{ $post->created_at }}</p>
                    </div>
                </div>
                </div>
            </div>

        @endforeach  

      </div>


{{-- AllPostList --}}

            {{-- @foreach($posts as $post)

            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4">
                  <img src="{{ asset( 'storage/'.$post -> image_at) }}" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h5 class="card-title">title:{{ $post->title }}</h5>
                    <p class="card-text">{{ $post->body }}</p>
                    <p class="card-text"><small class="text-muted"></small>{{ $post->created_at }}</p>
                    </div>
                </div>
                </div>
              </div>

            @endforeach   --}}
          {{-- @else
            <p>Non Post</p>              
          @endif --}}



          {{-- @foreach($posts as $post)
            
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ asset( 'storage/'.$post -> image_at) }}" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h5 class="card-title">title:{{ $post->title }}</h5>
                    <p class="card-text">{{ $post->body }}</p>
                    <p class="card-text"><small class="text-muted"></small>{{ $post->created_at }}</p>
                    </div>
                </div>
                </div>
              </div>

            @endforeach   --}}


            {{-- @foreach($posts as $post)
            
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4">
                  <img src="{{ asset( 'storage/'.$post -> image_at) }}" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h5 class="card-title">title:{{ $post->title }}</h5>
                    <p class="card-text">{{ $post->body }}</p>
                    <p class="card-text"><small class="text-muted"></small>{{ $post->created_at }}</p>
                    </div>
                </div>
                </div>
              </div>

            @endforeach   --}}
        

            
            {{-- <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                  <div class="col-md-4">
                    <img src="{{ asset( 'storage/'.$post -> image_at) }}" class="img-fluid rounded-start" alt="...">
                  </div>
                  <div class="col-md-8">
                    <div class="card-body">
                      <h5 class="card-title">Card title</h5>
                      <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                      <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                    </div>
                  </div>
                </div>
            </div> --}}

           <br> 
@endsection


<script src="{{ asset('js/filter.js') }}"></script>


@section('footer')
    @include('layouts.footer')
@endsection