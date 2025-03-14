@extends('layouts.app')

@section('content')

{{-- Search --}}
    <div class="search-button">
      <nav class="navbar navbar-light bg-light">
        <form class="form-inline d-flex">
          <input class="form-control me-3" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
      </nav>
    </div>


{{-- Categories --}}

      <div class="categories">
        <ul class="categories-list">
          <button>Food</button>
          <button>Cafe/Restaurant</button> 
          <button>Event</button>
          <button>Others</button>
        </ul>
      </div>    

{{-- AllPostList --}}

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

{{-- Footer Icon
            <div class="Footer">
              <a href="#"><i class="fas fa-home fa-3x"></i></a>
              <a href="#"><i class="fas fa-search fa-3x"></i></a>
              <a href="#"><i class="far fa-plus-square fa-3x"></i></a>
              <a href="#"><i class="fas fa-users fa-3x"></i></i></a>
              <a href="#"><i class="fas fa-user fa-3x"></i></a>
            </div> --}}




@endsection
