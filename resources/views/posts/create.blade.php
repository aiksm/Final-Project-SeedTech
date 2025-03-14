@extends('layouts.app')

@section('content')

@section('footer')
@include('layouts.footer')
@endsection






<form action="{{ route('posts.store') }}" method="POST">
<div class="container">
    {{-- <div class="row justify-content-center"> --}}
        {{-- <div class="col-md-8"> --}}
            {{-- <div class="card"> --}}
                {{-- <div class="card-group"> --}}
                    {{-- <div class="card"> --}}
                        <img src="" class="card-img-top" alt="...">
                        <div class="card-body">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control">
                            <br>
                            <label class="form-label">Text</label>
                            <textarea name="body" class="form-control" cols="3" rows="3"></textarea>
                            <br>
                            <label class="form-label">Tag</label>
                            <input type="text" name="due_date" class="form-control">


                            <br>
                            <button type="submit" class="btn btn-primary">Share</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form> 
@endsection
