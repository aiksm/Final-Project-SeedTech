@extends('layouts.app')

@section('content')



{{-- Search --}}
    <div class="search-button">
      <nav class="navbar navbar-light bg-light">
        <form class="form-inline d-flex">
          <input class="form-control me-3" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">🔍</button>
        </form>
      </nav>
    </div>


{{-- Categories --}}

      <div class="categories">
        <ul class="categories-list">
          <button class="filter-btn" data-genre="food">Food🍴</button>
          <button class="filter-btn" data-genre="cafe/restaurant">Cafe/Restaurant☕️</button> 
          <button class="filter-btn" data-genre="event">Event🚩</button>
          <button class="filter-btn" data-genre="others">Others</button>
        </ul>
      </div>    

{{-- AllPostList --}}

            @foreach($posts as $post)

            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4">
                    <img src="" class="img-fluid rounded-start" alt="...">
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

            @endforeach  
          {{-- @else
            <p>Non Post</p>              
          @endif --}}



          @foreach($posts as $post)
            
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4">
                    <img src="" class="img-fluid rounded-start" alt="...">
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

            @endforeach  


            @foreach($posts as $post)
            
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4">
                    <img src="" class="img-fluid rounded-start" alt="...">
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

            @endforeach  
        

            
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
             

<script src="{{ asset('js/filter.js') }}"></script>


            
@endsection

@section('footer')
    @include('layouts.footer')
@endsection