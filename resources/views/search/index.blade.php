

@extends('layouts.app')

@section('content')




    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>

    <form action="{{ route('search') }}" method="GET">
        <input type="text" name="query" value="{{ request('query') }}" placeholder="Search">
        <button type="submit">Search</button>
    </form>


    @if(isset($results))

        <h2>Search Result</h2>
        <ul>
            @forelse($results as $genre)
                <li>{{ $genre->name }} - {{ $genre->description }}</li>
            @empty
                <li>Not found</li>
            @endforelse

        </ul>
    @endif

@endsection



@section('footer')
    @include('layouts.footer')
@endsection
